<?php

// Сгенерировано из публичной OpenAPI. Изменения вносите в генератор.

namespace MindVoice\Sdk\Model;

use MindVoice\Sdk\Internal\Model;

/**
 * Финансовые сведения для AnalysisRunItem.
 *
 * @property-read TokenUsage $tokenUsage
 * @property-read string|null $cost
 * @property-read string|null $estimatedCost
 */
final class AnalysisRunItemBilling extends Model
{
    /** @internal */
    const FIELDS = [
        'token_usage' => ['tokenUsage', \MindVoice\Sdk\Model\TokenUsage::class, true, false],
        'cost' => ['cost', 'string', false, false],
        'estimated_cost' => ['estimatedCost', 'string', false, false],
    ];
}
