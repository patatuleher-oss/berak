<?php

class Provider_herosms extends Adapter
{
    private string $base = 'https://hero-sms.com/stubs/handler_api.php';

    private function call(string $action, array $params = [], int $timeout = 30): array {
        $params = array_merge(['api_key' => $this->apiKey, 'action' => $action], $params);
        return http_get($this->base . '?' . http_build_query($params), ['Accept: application/json'], $timeout);
    }

    public function getBalance(): ?float {
        $r = $this->call('getBalance');
        if (!$r['body']) return null;
        if (preg_match('/ACCESS_BALANCE:([\d.]+)/', (string) $r['body'], $m)) {
            return (float) $m[1];
        }
        $j = $r['json'] ?? null;
        return $j ? (float) ($j['balance'] ?? 0) : null;
    }

    public function syncInventory(int $timeout = 300): array {
        $services = $this->call('getServicesList', [], $timeout)['json']['services'] ?? [];
        $countries = $this->call('getCountryAndOperators', [], $timeout)['json']['countries'] ?? [];
        $rows = 0;
        foreach ($countries as $cid => $cinfo) {
            $cname = is_array($cinfo) ? ($cinfo['name'] ?? $cid) : $cinfo;
            foreach ($services as $svc) {
                $sid = $svc['code'] ?? '';
                $sname = $svc['name'] ?? $sid;
                if (!$sid) continue;
                $r = $this->call('getPrices', ['country' => $cid, 'service' => $sid], $timeout);
                $info = $r['json'][$cid][$sid] ?? null;
                if (!$info) continue;
                $costUsd = (float) ($info['cost'] ?? 0);
                $costIdr = $costUsd * $this->usdRate();
                $stock   = (int) ($info['count'] ?? 0);
                db_query(
                    "INSERT INTO inventory_cache_herosms (service_id,service_name,country_id,country_name,operator_id,cost_usd,cost_idr,stock)
                     VALUES (?,?,?,?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
                     cost_usd=VALUES(cost_usd), cost_idr=VALUES(cost_idr), stock=VALUES(stock), updated_at=NOW()",
                    [$sid, $sname, (string) $cid, (string) $cname, 'any', $costUsd, $costIdr, $stock]
                );
                $this->upsertMaster($sid, $sname, (string) $cid, (string) $cname, 'any', $costIdr, $costUsd, $stock);
                $rows++;
            }
        }
        return ['ok' => true, 'rows' => $rows];
    }

    private function upsertMaster(string $sid, string $sname, string $cid, string $cname, string $op, float $costIdr, float $costUsd, int $stock): void {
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
        $r = $this->call('getNumberV2', [
            'country'  => $row['provider_country_id'],
            'service'  => $row['provider_service_id'],
            'operator' => $row['operator'] ?: 'any',
        ]);
        $j = $r['json'] ?? null;
        if (!$j || empty($j['activationId'])) {
            return ['ok' => false, 'error' => 'failed to buy', 'raw' => $r];
        }
        return [
            'ok' => true,
            'provider_order_id' => (string) $j['activationId'],
            'phone'             => $j['phoneNumber'] ?? null,
            'cost'              => $j['activationCost'] ?? null,
            'raw'               => $j,
        ];
    }

    public function checkStatus(string $oid): array {
        $r = $this->call('getStatusV2', ['id' => $oid]);
        $j = $r['json'] ?? null;
        if (!$j) return ['status' => 'unknown', 'raw' => $r];
        $smsCode = $j['sms']['code'] ?? null;
        $smsText = $j['sms']['text'] ?? null;
        if ($smsCode && !$this->isWaitingPhrase($smsCode) && $smsCode !== 'code') {
            return ['status' => 'received', 'sms_text' => $smsText, 'sms_code' => $smsCode, 'raw' => $j];
        }
        return ['status' => 'waiting', 'raw' => $j];
    }
    public function finishOrder(string $oid): array {
        $r = $this->call('finishActivation', ['id' => $oid]);
        return ['ok' => trim((string) $r['body']) === 'OK', 'raw' => $r];
    }
    public function cancelOrder(string $oid): array {
        $r = $this->call('cancelActivation', ['id' => $oid]);
        return ['ok' => trim((string) $r['body']) === 'OK', 'raw' => $r];
    }
}
