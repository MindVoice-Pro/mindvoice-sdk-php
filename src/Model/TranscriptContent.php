<?php

// Сгенерировано из публичной OpenAPI. Изменения вносите в генератор.

namespace MindVoice\Sdk\Model;

use MindVoice\Sdk\Internal\Model;

/**
 * Типизированное сообщение TranscriptContent.
 *
 * @property-read string $language
 * @property-read list<TranscriptSegment> $segments
 * @property-read list<TranscriptWord> $words
 * @property-read list<TranscriptSearchResult> $searchResults
 * @property-read bool|null $hasDiarization
 * @property-read bool|null $showSpeakers
 * @property-read list<TranscriptParticipant>|null $participants
 * @property-read list<TranscriptParticipantIdentity>|null $participantIdentities
 */
final class TranscriptContent extends Model
{
    /** @internal */
    const FIELDS = [
        'language' => ['language', 'string', true, false],
        'segments' => ['segments', ['list', \MindVoice\Sdk\Model\TranscriptSegment::class], true, false],
        'words' => ['words', ['list', \MindVoice\Sdk\Model\TranscriptWord::class], true, false],
        'search_results' => ['searchResults', ['list', \MindVoice\Sdk\Model\TranscriptSearchResult::class], true, false],
        'has_diarization' => ['hasDiarization', 'bool', false, false],
        'show_speakers' => ['showSpeakers', 'bool', false, false],
        'participants' => ['participants', ['list', \MindVoice\Sdk\Model\TranscriptParticipant::class], false, false],
        'participant_identities' => ['participantIdentities', ['list', \MindVoice\Sdk\Model\TranscriptParticipantIdentity::class], false, false],
    ];
}
