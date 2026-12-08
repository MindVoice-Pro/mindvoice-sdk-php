<?php

// Сгенерировано из публичной OpenAPI. Изменения вносите в генератор.

namespace MindVoice\Sdk\Model;

use MindVoice\Sdk\Internal\Model;

/**
 * Настройки поиска речи и сокращения пауз перед
 * транскрибацией.
 *
 * @property-read float|null $threshold
 * @property-read float|null $negThreshold
 * @property-read int|null $samplingRate
 * @property-read int|null $minSpeechDurationMs
 * @property-read int|null $minSilenceDurationMs
 * @property-read int|null $speechPadMs
 * @property-read float|null $maxSpeechDurationS
 * @property-read int|null $minSilenceAtMaxSpeech
 * @property-read bool|null $useMaxPossSilAtMaxSpeech
 * @property-read int|null $minTrimGapMs
 */
final class VADSettings extends Model
{
    /** @internal */
    const FIELDS = [
        'threshold' => ['threshold', 'float', false, false],
        'neg_threshold' => ['negThreshold', 'float', false, true],
        'sampling_rate' => ['samplingRate', 'int', false, false],
        'min_speech_duration_ms' => ['minSpeechDurationMs', 'int', false, false],
        'min_silence_duration_ms' => ['minSilenceDurationMs', 'int', false, false],
        'speech_pad_ms' => ['speechPadMs', 'int', false, false],
        'max_speech_duration_s' => ['maxSpeechDurationS', 'float', false, true],
        'min_silence_at_max_speech' => ['minSilenceAtMaxSpeech', 'int', false, false],
        'use_max_poss_sil_at_max_speech' => ['useMaxPossSilAtMaxSpeech', 'bool', false, false],
        'min_trim_gap_ms' => ['minTrimGapMs', 'int', false, false],
    ];
}
