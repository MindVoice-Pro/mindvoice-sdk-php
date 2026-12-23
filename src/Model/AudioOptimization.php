<?php

// Сгенерировано из публичной OpenAPI. Изменения вносите в генератор.

namespace MindVoice\Sdk\Model;

use MindVoice\Sdk\Internal\Model;

/**
 * Длительности и доля исключённых участков по завершённым
 * запускам.
 *
 * @property-read float $originalDurationSeconds
 * @property-read float $processedDurationSeconds
 * @property-read float $removedDurationSeconds
 * @property-read float $removedPercent
 */
final class AudioOptimization extends Model
{
    /** @internal */
    const FIELDS = [
        'original_duration_seconds' => ['originalDurationSeconds', 'float', true, false],
        'processed_duration_seconds' => ['processedDurationSeconds', 'float', true, false],
        'removed_duration_seconds' => ['removedDurationSeconds', 'float', true, false],
        'removed_percent' => ['removedPercent', 'float', true, false],
    ];
}
