<?php

class Provider_fivesim extends Adapter
{
    private string $base = 'https://5sim.net/v1';

    private function authHeaders(): array {
        return ['Authorization: Bearer ' . $this->apiKey, 'Accept: application/json'];
    }

    public function getBalance(): ?float {
        $r = http_get($this->base . '/user/profile', $this->authHeaders());
        $j = $r['json'] ?? null;
        return $j ? (float) ($j['balance'] ?? 0) : null;
    }

    public function syncInventory(int $timeout = 300): array {
        $r = http_get($this->base . '/guest/prices', $this->authHeaders(), $timeout);
        $data = $r['json'] ?? [];
        if (!is_array($data)) return ['ok' => false, 'error' => 'no data'];
        $rows = 0;
        foreach ($data as $product => $countries) {
            if (!is_array($countries)) continue;
            foreach ($countries as $country => $operators) {
                if (!is_array($operators)) continue;
                $bestCost = 0; $bestStock = 0;
                foreach ($operators as $op => $info) {
                    $cost = (float) ($info['cost'] ?? 0);
                    $cnt  = (int) ($info['count'] ?? 0);
                    if ($cnt > $bestStock || ($cnt === $bestStock && ($bestCost === 0 || $cost < $bestCost))) {
                        $bestCost = $cost; $bestStock = $cnt;
                    }
                }
                db_query(
                    "INSERT INTO inventory_cache_fivesim (product,country,operator,cost_usd,stock)
                     VALUES (?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE cost_usd=VALUES(cost_usd), stock=VALUES(stock), updated_at=NOW()",
                    [$product, $country, 'any', $bestCost, $bestStock]
                );
                $costIdr = $bestCost * $this->usdRate();
                $priceUsd = round($bestCost * (1 + $this->markupPercent() / 100), 4);
                db_query(
                    "INSERT INTO inventory_cache_master
                     (service_slug,service_name,country_slug,country_name,provider_code,operator,provider_service_id,provider_country_id,cost_idr,cost_usd,price_usd,stock)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
                     cost_idr=VALUES(cost_idr), cost_usd=VALUES(cost_usd), price_usd=VALUES(price_usd), stock=VALUES(stock), updated_at=NOW()",
                    [slugify($product), ucfirst($product), slugify($country), ucfirst($country), $this->code, 'any', $product, $country, $costIdr, $bestCost, $priceUsd, $bestStock]
                );
                $rows++;
            }
        }
        return ['ok' => true, 'rows' => $rows];
    }

    public function buyNumber(array $row): array {
        $url = sprintf(
            '%s/user/buy/activation/%s/%s/%s',
            $this->base,
            $row['provider_country_id'],
            $row['operator'] ?: 'any',
            $row['provider_service_id']
        );
        $r = http_get($url, $this->authHeaders());
        $j = $r['json'] ?? null;
        if (!$j || empty($j['id'])) return ['ok' => false, 'error' => $r['body'] ?? 'failed', 'raw' => $r];
        return [
            'ok' => true,
            'provider_order_id' => (string) $j['id'],
            'phone'             => $j['phone'] ?? null,
            'cost'              => $j['price'] ?? null,
            'raw'               => $j,
        ];
    }

    public function checkStatus(string $oid): array {
        $r = http_get($this->base . '/user/check/' . $oid, $this->authHeaders());
        $j = $r['json'] ?? null;
        if (!$j) return ['status' => 'unknown', 'raw' => $r];
        $st = strtoupper((string) ($j['status'] ?? ''));
        $sms = $j['sms'] ?? [];
        if ($st === 'RECEIVED' && !empty($sms[0]['text'])) {
            $text = $sms[0]['text'];
            if ($this->isWaitingPhrase($text)) return ['status' => 'waiting', 'raw' => $j];
            $code = $sms[0]['code'] ?? $this->extractCode($text);
            return ['status' => 'received', 'sms_text' => $text, 'sms_code' => $code, 'raw' => $j];
        }
        if ($st === 'CANCELED' || $st === 'CANCELLED') return ['status' => 'cancelled', 'raw' => $j];
        if ($st === 'TIMEOUT') return ['status' => 'expired', 'raw' => $j];
        return ['status' => 'waiting', 'raw' => $j];
    }

    public function finishOrder(string $oid): array {
        $r = http_get($this->base . '/user/finish/' . $oid, $this->authHeaders());
        return ['ok' => $r['status'] === 200, 'raw' => $r];
    }
    public function cancelOrder(string $oid): array {
        $r = http_get($this->base . '/user/cancel/' . $oid, $this->authHeaders());
        return ['ok' => $r['status'] === 200, 'raw' => $r];
    }
}
