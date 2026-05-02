<?php
/**
 * Universal Provider Adapter interface.
 * Every provider returns a unified shape so the engine can treat them all the same.
 *
 * Methods:
 *   getBalance(): float|null   USD-equivalent balance (best effort)
 *   syncInventory(int $timeout=300): array  Pulls services/countries/prices and persists into per-provider table + master.
 *   buyNumber(array $row): array Creates an order. $row is the inventory_cache_master row.
 *      returns ['ok'=>bool, 'provider_order_id'=>?string, 'phone'=>?string, 'cost'=>?float, 'error'=>?string, 'raw'=>mixed]
 *   checkStatus(string $providerOrderId): array
 *      ['status'=>'waiting'|'received'|'cancelled'|'expired'|'failed'|'unknown', 'sms_text'=>?string, 'sms_code'=>?string, 'raw'=>mixed]
 *   finishOrder(string $providerOrderId): array
 *   cancelOrder(string $providerOrderId): array
 */
abstract class Adapter
{
    public string $code;
    public string $name;
    public string $apiKey;

    public function __construct(string $code, string $name, string $apiKey) {
        $this->code = $code;
        $this->name = $name;
        $this->apiKey = $apiKey;
    }

    abstract public function getBalance(): ?float;
    abstract public function syncInventory(int $timeout = 300): array;
    abstract public function buyNumber(array $row): array;
    abstract public function checkStatus(string $providerOrderId): array;
    abstract public function finishOrder(string $providerOrderId): array;
    abstract public function cancelOrder(string $providerOrderId): array;

    /** Public proxy used by orders engine. */
    public function isWaitingPhraseProxy(?string $text): bool {
        return $this->isWaitingPhrase($text);
    }

    /** "Waiting" / "menunggu" / "timeout" / "time out" must NOT be treated as a code. */
    protected function isWaitingPhrase(?string $text): bool {
        if (!$text) return true;
        $t = mb_strtolower(trim($text));
        $bad = ['waiting','menunggu','time out','timeout','wait','wait sms','waiting sms','pending','waiting for sms','expired','expire','cancel','cancelled','batal'];
        foreach ($bad as $b) if ($t === $b || str_contains($t, $b)) return true;
        return false;
    }

    /** Extract a numeric/alphanumeric OTP from raw SMS text (best effort). */
    protected function extractCode(?string $text): ?string {
        if (!$text) return null;
        if ($this->isWaitingPhrase($text)) return null;
        if (preg_match('/\b(\d{4,8})\b/', $text, $m)) return $m[1];
        if (preg_match('/\b([A-Z0-9]{4,10})\b/', $text, $m)) return $m[1];
        return null;
    }

    protected function usdRate(): float {
        return (float) (setting('idr_to_usd_divisor') ?: 17000);
    }

    protected function markupPercent(): float {
        return (float) (setting('markup_percent') ?: 20);
    }
}
