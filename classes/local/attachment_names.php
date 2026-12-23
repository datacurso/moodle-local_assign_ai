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

namespace local_assign_ai\local;

/**
 * Neutral names for the files that leave the site, since a file name often carries the student's name.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class attachment_names {
    /**
     * Rename each file to attachment-<n>, keeping the extension only when it is a known file type.
     *
     * @param array $files File entries with a filename key.
     * @return array The same entries with neutral file names.
     */
    public static function neutralise(array $files): array {
        $types = \core_filetypes::get_types();
        $result = [];
        $number = 0;
        foreach ($files as $file) {
            $number++;
            $name = 'attachment-' . $number;
            $extension = pathinfo((string) ($file['filename'] ?? ''), PATHINFO_EXTENSION);
            $extension = \core_text::strtolower($extension);
            if (isset($types[$extension])) {
                $name .= '.' . $extension;
            }
            $file['filename'] = $name;
            $result[] = $file;
        }
        return $result;
    }
}
