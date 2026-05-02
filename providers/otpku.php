<?php

class Provider_otpku extends Adapter
{
    private string $base = 'https://www.otpku.co.id/api/';

    private function call(string $action, array $params = [], int $timeout = 30): array {
        $params = array_merge(['api_key' => $this->apiKey, 'action' => $action], $params);
        return http_get($this->base . '?' . http_build_query($params), ['Accept: application/json'], $timeout);
    }

    public function getBalance(): ?float {
        $r = $this->call('getBalance');
        $j = $r['json'] ?? null;
        if (!$j) return null;
        $bal = (float) ($j['balance'] ?? $j['saldo'] ?? 0);
        return $bal / $this->usdRate();
    }

    public function syncInventory(int $timeout = 300): array {
        $services = $this->call('getServices', [], $timeout)['json']['services'] ?? [];
        $countries = $this->call('getCountries', [], $timeout)['json']['countries'] ?? [];

        $rows = 0;
        foreach ($countries as $cid => $cname) {
            $r = $this->call('getPrices', ['country' => $cid], $timeout);
            $prices = $r['json']['prices'][$cid] ?? [];
            if (!is_array($prices)) continue;
            foreach ($prices as $code => $info) {
                if (!isset($services[$code])) continue;
                $sname = $services[$code]['name'] ?? $code;
                $cost  = (float) ($info['cost'] ?? 0); // already in IDR
                $stock = (int) ($info['count'] ?? 0);
                db_query(
                    "INSERT INTO inventory_cache_otpku (service_id,service_name,country_id,country_name,operator_id,cost_idr,stock)
                     VALUES (?,?,?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
                     cost_idr=VALUES(cost_idr), stock=VALUES(stock), updated_at=NOW()",
                    [$code, $sname, (string) $cid, (string) $cname, 'any', $cost, $stock]
                );
                $this->upsertMaster($code, $sname, (string) $cid, (string) $cname, 'any', $cost, $stock);
                $rows++;
            }
        }
        return ['ok' => true, 'rows' => $rows];
    }

    private function upsertMaster(string $sid, string $sname, string $cid, string $cname, string $op, float $costIdr, int $stock): void {
        $costUsd  = $costIdr / $this->usdRate();
        $priceUsd = round($costUsd * (1 + $this->markupPercent() / 100), 4);
        db_query(
            "INSERT INTO inventory_cache_master
             (service_slug,service_name,country_slug,country_name,provider_code,operator,provider_service_id,provider_country_id,cost_idr,cost_usd,price_usd,stock)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
             cost_idr=VALUES(cost_idr), cost_usd=VALUES(cost_usd), price_usd=VALUES(price_usd), stock=VALUES(stock), updated_at=NOW()",
            [slugify($sname), $sname, slugify($cname), $cname, $this->code, $op, $sid, $cid, $costIdr, $costUsd, $priceUsd, $stock]
        );
    }

    public function buyNumber(array $row): array {
        $r = $this->call('getNumber', ['service' => $row['provider_service_id'], 'country' => $row['provider_country_id']]);
        $j = $r['json'] ?? null;
        if (!$j || empty($j['success'])) {
            return ['ok' => false, 'error' => $j['message'] ?? 'failed', 'raw' => $r];
        }
        return [
            'ok' => true,
            'provider_order_id' => (string) ($j['activation_id'] ?? ''),
            'phone'             => $j['phone_number'] ?? null,
            'cost'              => $j['cost'] ?? null,
            'raw'               => $j,
        ];
    }

    public function checkStatus(string $oid): array {
        $r = $this->call('getStatus', ['id' => $oid]);
        $j = $r['json'] ?? null;
        if (!$j) return ['status' => 'unknown', 'raw' => $r];
        $st = strtolower((string) ($j['status'] ?? ''));
        if ($st === 'received' && !empty($j['code'])) {
            return ['status' => 'received', 'sms_text' => $j['code'], 'sms_code' => $j['code'], 'raw' => $j];
        }
        if ($this->isWaitingPhrase($st) || $st === '' ) return ['status' => 'waiting', 'raw' => $j];
        if (str_contains($st, 'cancel')) return ['status' => 'cancelled', 'raw' => $j];
        return ['status' => 'waiting', 'raw' => $j];
    }
    public function finishOrder(string $oid): array { return ['ok' => true]; }
    public function cancelOrder(string $oid): array {
        $r = $this->call('cancelActivation', ['id' => $oid]);
        return ['ok' => !empty($r['json']['success']), 'raw' => $r];
    }
}
