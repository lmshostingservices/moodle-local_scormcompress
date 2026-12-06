<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Adhoc task that compresses a single SCORM package.
 *
 * @package    local_scormcompress
 * @copyright  2026 Jamie <nct185@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_scormcompress\task;

use core\task\adhoc_task;
use local_scormcompress\local\compressor;

/**
 * Recompresses the media inside an uploaded SCORM package.
 */
class compress_scorm_task extends adhoc_task {
    /**
     * Human readable name shown in the task logs.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('taskcompress', 'local_scormcompress');
    }

    /**
     * Execute the task.
     */
    public function execute(): void {
        $data = $this->get_custom_data();
        if (empty($data->scormid) || empty($data->cmid)) {
            return;
        }

        // The plugin compresses packages once it is unlocked for this site (LMS Labs licence).
        if (!\local_scormcompress\unlock_verifier::is_unlocked()) {
            mtrace('SCORM Compress is locked: ' . \local_scormcompress\unlock_verifier::locked_message());
            return;
        }

        $compressor = new compressor();
        $compressor->process_scorm((int)$data->scormid, (int)$data->cmid, (int)($data->courseid ?? 0));
    }
}
