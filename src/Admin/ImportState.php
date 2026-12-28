<?php

/**
 * Where an import from Novashare stands, for the Buttons screen to say.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Admin;

use KraftySprouts\Sharely\Import\NovashareImporter;
use KraftySprouts\Sharely\Jobs\ApplyImport;
use KraftySprouts\Sharely\Store\State;

/**
 * Where an import from Novashare stands: none, waiting for someone to bring
 * its settings over, or done with a few things left to set by hand.
 *
 * @since 1.3.0
 */
final class ImportState
{
    /**
     * @return array{state: string, todo: string}
     *
     * @since 1.3.0
     */
    public static function now(): array
    {
        $state = new State;
        $todo = $state->get(ApplyImport::TODO);

        return [
            'state' => match (true) {
                is_string($todo) => 'done',
                $state->get(NovashareImporter::PENDING) !== null => 'waiting',
                default => 'none',
            },
            'todo' => is_string($todo) ? $todo : '',
        ];
    }

    /**
     * Forgets an import someone has dealt with, so the screen stops
     * mentioning it.
     *
     * @since 1.3.0
     */
    public static function dismiss(): void
    {
        (new State)->forget(ApplyImport::TODO, NovashareImporter::PENDING);
    }
}
