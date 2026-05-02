<?php

class Provider_otpcepat extends Adapter
{
    private string $base = 'https://otpcepat.org/api/handler_api.php';

    private function call(string $action, array $params = [], int $timeout = 30): array {
        $params = array_merge(['api_key' => $this->apiKey, 'action' => $action], $params);
        $url = $this->base . '?' . http_build_query($params);
        $r = http_get($url, ['Accept: application/json'], $timeout);
        return $r;
    }

    public function getBalance(): ?float {
        $r = $this->call('getBalance');
        if (!$r['json'] || empty($r['json']['data']['saldo'])) return null;
        return (float) $r['json']['data']['saldo'] / $this->usdRate();
    }

    public function syncInventory(int $timeout = 300): array {
        $countries = $this->call('getCountries', [], $timeout)['json']['data'] ?? [];
        $countByCode = [];
        foreach ($countries as $c) {
            $countByCode[(string) $c['countryID']] = $c['countryName'];
        }
        db_query("DELETE FROM inventory_cache_otpcepat WHERE updated_at < (NOW() - INTERVAL 2 DAY)");
        $rows = 0;
        foreach ($countByCode as $cid => $cname) {
            $svc = $this->call('getServices', ['country_id' => $cid], $timeout)['json']['data'] ?? [];
            if (!is_array($svc)) continue;
            foreach ($svc as $s) {
                $sid = (string) ($s['serviceID'] ?? '');
                $sname = (string) ($s['serviceName'] ?? '');
                $price = (float) ($s['price'] ?? 0);
                if ($sid === '' || $sname === '') continue;
                db_query(
                    "INSERT INTO inventory_cache_otpcepat (service_id,service_name,country_id,country_name,operator_id,cost_idr,stock)
                     VALUES (?,?,?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
                     cost_idr=VALUES(cost_idr), stock=VALUES(stock), updated_at=NOW()",
                    [$sid, $sname, $cid, $cname, 'random', $price, 100]
                );
                $rows++;
                $this->upsertMaster($sid, $sname, $cid, $cname, 'random', $price, 100);
            }
        }
        return ['ok' => true, 'rows' => $rows];
    }

    private function upsertMaster(string $sid, string $sname, string $cid, string $cname, string $op, float $costIdr, int $stock): void {
        $costUsd  = $costIdr / $this->usdRate();
        $priceUsd = round($costUsd * (1 + $this->markupPercent() / 100), 4);
        $service_slug = slugify($sname);
        $country_slug = slugify($cname);
        db_query(
            "INSERT INTO inventory_cache_master
             (service_slug,service_name,country_slug,country_name,provider_code,operator,provider_service_id,provider_country_id,cost_idr,cost_usd,price_usd,stock)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
             cost_idr=VALUES(cost_idr), cost_usd=VALUES(cost_usd), price_usd=VALUES(price_usd), stock=VALUES(stock), updated_at=NOW()",
            [$service_slug, $sname, $country_slug, $cname, $this->code, $op, $sid, $cid, $costIdr, $costUsd, $priceUsd, $stock]
        );
    }

    public function buyNumber(array $row): array {
        $r = $this->call('get_order', [
            'operator_id' => $row['operator'] ?: 'random',
            'service_id'  => $row['provider_service_id'],
            'country_id'  => $row['provider_country_id'],
        ]);
        $j = $r['json'] ?? null;
        if (!$j || empty($j['status']) || $j['status'] !== true) {
            return ['ok' => false, 'error' => $j['msg'] ?? ('HTTP ' . ($r['status'] ?? '?')), 'raw' => $r];
        }
        return [
            'ok' => true,
            'provider_order_id' => $j['data']['order_id'] ?? null,
            'phone'             => $j['data']['number'] ?? null,
            'cost'              => $j['data']['price'] ?? null,
            'raw'               => $j,
        ];
    }

    public function checkStatus(string $oid): array {
        $r = $this->call('get_status', ['order_id' => $oid]);
        $j = $r['json'] ?? null;
        if (!$j || empty($j['status']) || $j['status'] !== true) {
            return ['status' => 'unknown', 'raw' => $r];
        }
        $stat = strtolower((string) ($j['data']['status'] ?? ''));
        $sms  = $j['data']['sms'] ?? null;
        if ($this->isWaitingPhrase($stat)) {
            return ['status' => 'waiting', 'sms_text' => null, 'sms_code' => null, 'raw' => $j];
        }
        if (str_contains($stat, 'cancel')) {
            return ['status' => 'cancelled', 'raw' => $j];
        }
        if (str_contains($stat, 'recieved') || str_contains($stat, 'received') || str_contains($stat, 'done')) {
            if ($this->isWaitingPhrase($sms)) {
                return ['status' => 'waiting', 'raw' => $j];
            }
            return [
                'status'   => 'received',
                'sms_text' => $sms,
                'sms_code' => $this->extractCode($sms),
                'raw'      => $j,
            ];
        }
        return ['status' => 'waiting', 'raw' => $j];
    }

    public function finishOrder(string $oid): array {
        $r = $this->call('set_status', ['order_id' => $oid, 'status' => 4]);
        return ['ok' => !empty($r['json']['status']), 'raw' => $r];
    }
    public function cancelOrder(string $oid): array {
        $r = $this->call('set_status', ['order_id' => $oid, 'status' => 2]);
        return ['ok' => !empty($r['json']['status']), 'raw' => $r];
    }
}
