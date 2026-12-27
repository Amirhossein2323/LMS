<?php
// SPDX-License-Identifier: GPL-3.0-or-later
defined('MOODLE_INTERNAL') || die();

$THEME->name = 'iwan';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];
$THEME->scss = static function($theme) {
    global $CFG;
    $dir = $CFG->dirroot . '/theme/iwan/scss/';
    return file_get_contents($dir . 'tokens.scss') . "\n" .
        file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss') . "\n" .
        file_get_contents($dir . 'iwan.scss') . "\n" .
        file_get_contents($dir . 'sections.scss') . "\n" .
        file_get_contents($dir . 'pages.scss');
};
