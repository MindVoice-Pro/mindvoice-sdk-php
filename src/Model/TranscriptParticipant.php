<?php

// Сгенерировано из публичной OpenAPI. Изменения вносите в генератор.

namespace MindVoice\Sdk\Model;

use MindVoice\Sdk\Internal\Model;

/**
 * Именованный участник аудиозаписи.
 *
 * @property-read string $speaker
 * @property-read int $channel
 * @property-read string $role
 * @property-read string|null $name
 * @property-read string|null $externalId
 * @property-read string|null $nameMetaKey
 * @property-read string|null $idMetaKey
 * @property-read string|null $nameMetaValue
 * @property-read string|null $idMetaValue
 */
final class TranscriptParticipant extends Model
{
    /** @internal */
    const FIELDS = [
        'speaker' => ['speaker', 'string', true, false],
        'channel' => ['channel', 'int', true, false],
        'role' => ['role', 'string', true, false],
        'name' => ['name', 'string', false, true],
        'external_id' => ['externalId', 'string', false, true],
        'name_meta_key' => ['nameMetaKey', 'string', false, true],
        'id_meta_key' => ['idMetaKey', 'string', false, true],
        'name_meta_value' => ['nameMetaValue', 'string', false, true],
        'id_meta_value' => ['idMetaValue', 'string', false, true],
    ];
}
