<?php

class Provider_ditznesia extends Adapter
{
    private string $base = 'https://api.jasaotp.id/v1';

    private function get(string $endpoint, array $params = [], int $timeout = 30): array {
        $params = array_merge(['api_key' => $this->apiKey], $params);
        $url = $this->base . '/' . ltrim($endpoint, '/') . '?' . http_build_query($params);
        return http_get($url, ['Accept: application/json'], $timeout);
    }

    public function getBalance(): ?float {
        $r = $this->get('balance.php');
        if (!$r['json'] || empty($r['json']['success'])) return null;
        return (float) ($r['json']['data']['saldo'] ?? 0) / $this->usdRate();
    }

    public function syncInventory(int $timeout = 300): array {
        $countries = $this->get('negara.php', [], $timeout)['json']['data'] ?? [];
        $rows = 0;
        foreach ($countries as $c) {
            $cid = (string) $c['id_negara'];
            $cname = (string) $c['nama_negara'];
            $svc = $this->get('layanan.php', ['negara' => $cid], $timeout)['json']['data'] ?? [];
            if (!is_array($svc)) continue;
            foreach ($svc as $sid => $info) {
                $sname = $info['layanan'] ?? $sid;
                $price = (float) ($info['harga'] ?? 0);
                $stock = (int) ($info['stok'] ?? 0);
                db_query(
                    "INSERT INTO inventory_cache_ditznesia (service_id,service_name,country_id,country_name,operator_id,cost_idr,stock)
                     VALUES (?,?,?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE service_name=VALUES(service_name), country_name=VALUES(country_name),
                     cost_idr=VALUES(cost_idr), stock=VALUES(stock), updated_at=NOW()",
                    [$sid, $sname, $cid, $cname, 'any', $price, $stock]
                );
                $this->upsertMaster($sid, $sname, $cid, $cname, 'any', $price, $stock);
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
        $r = $this->get('order.php', [
            'negara'  => $row['provider_country_id'],
            'layanan' => $row['provider_service_id'],
            'operator'=> $row['operator'] ?: 'any',
        ]);
        $j = $r['json'] ?? null;
        if (!$j || empty($j['success'])) {
            return ['ok' => false, 'error' => $j['message'] ?? 'failed', 'raw' => $r];
        }
        return [
            'ok' => true,
            'provider_order_id' => (string) ($j['data']['order_id'] ?? ''),
            'phone'             => $j['data']['number'] ?? null,
            'cost'              => null,
            'raw'               => $j,
        ];
    }

    public function checkStatus(string $oid): array {
        $r = $this->get('sms.php', ['id' => $oid]);
        $j = $r['json'] ?? null;
        if (!$j) return ['status' => 'unknown', 'raw' => $r];
        if (empty($j['success'])) {
            $msg = strtolower((string) ($j['message'] ?? ''));
            if ($this->isWaitingPhrase($msg)) return ['status' => 'waiting', 'raw' => $j];
            return ['status' => 'unknown', 'raw' => $j];
        }
        $code = $j['data']['otp'] ?? null;
        if (!$code || $this->isWaitingPhrase($code)) {
            return ['status' => 'waiting', 'raw' => $j];
        }
        return ['status' => 'received', 'sms_text' => $code, 'sms_code' => $this->extractCode($code) ?: $code, 'raw' => $j];
    }

    public function finishOrder(string $oid): array {
        return ['ok' => true]; // Ditznesia auto-finishes when SMS received
    }
    public function cancelOrder(string $oid): array {
        $r = $this->get('cancel.php', ['id' => $oid]);
        return ['ok' => !empty($r['json']['success']), 'raw' => $r];
    }
}
