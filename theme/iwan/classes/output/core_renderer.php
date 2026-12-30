<?php
// SPDX-License-Identifier: GPL-3.0-or-later
namespace theme_iwan\output;

defined('MOODLE_INTERNAL') || die();

/** FanAmooz learning workspace. All personal data comes from the current Moodle session. */
class core_renderer extends \theme_boost\output\core_renderer {
    /** Use the bundled brand independently of the site-wide uploaded logos. */
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        return $this->image_url('fanamooz', 'theme_iwan');
    }

    public function get_compact_logo_url($maxwidth = 300, $maxheight = 300) {
        return $this->image_url('fanamooz', 'theme_iwan');
    }

    public function favicon() {
        return $this->image_url('fanamooz-tab', 'theme_iwan');
    }

    /** Keep Moodle's login form, authentication providers and validation intact. */
    public function render_from_template($templatename, $context) {
        if ($templatename === 'core/loginform' && is_object($context)) {
            $context = clone $context;
            $context->sitename = $this->label('brand');
        }
        return parent::render_from_template($templatename, $context);
    }

    public function context_header($headerinfo = null, $headinglevel = 1): string {
        if ($this->page->pagetype === 'site-index' && empty($headerinfo['heading'])) {
            $headerinfo = $headerinfo ?? [];
            $headerinfo['heading'] = $this->label('brand');
        }
        return parent::context_header($headerinfo, $headinglevel);
    }

    public function page_title() {
        if ($this->page->pagetype === 'site-index') {
            return $this->label('brand');
        }
        if ($this->page->pagetype === 'login-index') {
            return get_string('loginto', 'core', $this->label('brand'));
        }
        return parent::page_title();
    }

    private function label(string $key): string {
        return get_string($key, 'theme_iwan');
    }

    private function metric(string $key, int $value, string $icon): array {
        return ['name' => $this->label($key), 'value' => $value, 'icon' => $icon];
    }

    /** Keep minimal, embedded and assessment delivery layouts free of extra navigation. */
    private function section_bar(string $layout): string {
        global $CFG, $USER;
        $type = $this->page->pagetype;
        if (!in_array($layout, ['standard', 'course', 'coursecategory', 'incourse', 'admin', 'mypublic', 'base'], true)
                || preg_match('/^(mod-quiz-(attempt|summary)|mod-lesson-continue|mod-scorm-player|login-|admin-index)/', $type)) {
            return '';
        }
        $groups = [
            'questionbank' => 'question|mod-qbank',
            'insights' => 'report|reportbuilder|admin-report|admin-tool-analytics',
            'record' => 'grade',
            'evaluation' => 'mod-(assign|quiz|workshop|choice|feedback)',
            'community' => 'mod-(forum|wiki|glossary|data)|blog|tag',
            'reading' => 'mod-(book|page|resource|url|folder|imscp)',
            'live' => 'mod-(jitsi|bigbluebuttonbn)',
            'schedule' => 'calendar',
            'alerts' => 'message-output|message-notification',
            'inbox' => 'message',
            'register' => 'enrol|group|user-index',
            'archive' => 'files|backup|repository|user-files',
            'achieve' => 'badges|competency|admin-tool-lp|mod-customcert',
            'account' => 'user|notes',
            'searcharea' => 'search|course-search',
            'cataloglink' => 'course-index|course-management',
            'adminarea' => 'admin',
        ];
        $section = $layout === 'admin' ? 'adminarea' : 'learn';
        foreach ($groups as $key => $pattern) {
            if (preg_match('/^(?:' . $pattern . ')(?:-|$)/', $type)) {
                $section = $key;
                break;
            }
        }
        $links = [];
        $add = function(string $key, string $icon, string $path, array $params = []) use (&$links) {
            $links[] = ['text' => $this->label($key), 'icon' => $icon, 'url' => new \moodle_url($path, $params)];
        };
        $member = isloggedin() && !isguestuser();
        $id = (int)$this->page->course->id;
        if ($id && $id !== (int)SITEID) {
            $context = \context_course::instance($id);
            $add('courseback', 'book-open', '/course/view.php', ['id' => $id]);
            if ($member && has_capability('moodle/course:viewparticipants', $context)) {
                $add('memberslink', 'users', '/user/index.php', ['id' => $id]);
            }
            if ($member && !empty($this->page->course->showgrades) &&
                    (has_capability('moodle/grade:view', $context) || has_capability('moodle/grade:viewall', $context))) {
                $add('gradebook', 'chart-bar', '/grade/report/index.php', ['id' => $id]);
            }
        }
        if ($member) {
            $add('dashlink', 'house', '/my/');
            $add('courses', 'book', '/my/courses.php');
            if (empty($CFG->disablecalendar)) {
                $add('calendarlink', 'calendar', '/calendar/view.php', ['view' => 'month']);
            }
            if (!empty($CFG->messaging)) {
                $add('inbox', 'comments', '/message/index.php');
            }
            $add('alerts', 'bell', '/message/output/popup/notifications.php');
            $add('personal', 'user', '/user/profile.php');
            $add('tools', 'sliders', '/user/preferences.php');
            if (has_capability('moodle/user:manageownfiles', \context_user::instance($USER->id))) {
                $add('fileslink', 'folder-open', '/user/files.php');
            }
            if (is_siteadmin()) {
                $add('adminarea', 'gear', '/' . $CFG->admin . '/search.php');
                $add('people', 'users', '/' . $CFG->admin . '/user.php');
                $add('manage', 'layer-group', '/course/management.php');
            }
        }
        $add('cataloglink', 'compass', '/course/index.php');
        return $this->render_from_template('theme_iwan/section', [
            'title' => $this->label($section),
            'area' => $section,
            'links' => $links,
            'finder' => $layout === 'course' && !empty($this->page->theme->usescourseindex),
        ]);
    }

    public function full_header() {
        global $CFG, $DB, $USER;
        $header = parent::full_header();
        $layout = $this->page->pagelayout;
        // Moodle also uses mydashboard for full-height private conversations.
        if ($this->page->user_is_editing() ||
                ($layout === 'mydashboard' && $this->page->pagetype !== 'my-index')) {
            return $header;
        }
        if (!in_array($layout, ['frontpage', 'mydashboard', 'mycourses'], true)) {
            return $header . $this->section_bar($layout);
        }
        $member = isloggedin() && !isguestuser();
        $home = $layout === 'frontpage';
        $dashboard = $layout === 'mydashboard';
        $admin = $member && is_siteadmin();
        $data = [
            'home' => $home,
            'dashboard' => $dashboard,
            'compact' => $layout === 'mycourses',
            'member' => $member,
            'admin' => $admin,
            'calendar' => $member && empty($CFG->disablecalendar),
            'title' => $this->label('catalog'),
            'label' => $this->label('brand'),
            'action' => $this->label('start'),
            'url' => new \moodle_url('/course/index.php'),
        ];
        if (!$home && $member) {
            require_once($CFG->dirroot . '/course/lib.php');
            $data['title'] = $this->label('training');
            if ($admin) {
                $data['label'] = $this->label('manager');
                $data['title'] = $this->label('adminhub');
                $data['action'] = $this->label('manage');
                $data['url'] = new \moodle_url('/course/management.php');
                if ($dashboard) {
                    $total = $DB->count_records_select('course', 'id <> ?', [SITEID]);
                    $visible = $DB->count_records_select('course', 'id <> ? AND visible = 1', [SITEID]);
                    $accounts = $DB->count_records_select('user',
                        'deleted = 0 AND suspended = 0 AND confirmed = 1 AND id <> ?', [$CFG->siteguest]);
                    $data['metrics'] = [
                        $this->metric('allcourses', $total, 'layer-group'),
                        $this->metric('visible', $visible, 'eye'),
                        $this->metric('accounts', $accounts, 'users'),
                    ];
                    $category = \core_course_category::get_nearest_editable_subcategory(
                        \core_course_category::user_top(), ['create']);
                    if ($category) {
                        $data['createurl'] = new \moodle_url('/course/edit.php', ['category' => $category->id]);
                    }
                }
            } else if ($dashboard) {
                $courses = enrol_get_users_courses($USER->id, true, 'enablecompletion');
                $editable = [];
                foreach ($courses as $course) {
                    if (has_capability('moodle/course:manageactivities', \context_course::instance($course->id))) {
                        $editable[$course->id] = $course;
                    }
                }
                $completed = $DB->get_fieldset_select('course_completions', 'course',
                    'userid = ? AND timecompleted > 0', [$USER->id]);
                $data['metrics'] = [
                    $this->metric('enrolled', count($courses), 'book-open'),
                    $this->metric('finished', count(array_intersect(array_keys($courses), $completed)), 'circle-check'),
                ];
                if ($editable) {
                    $data['metrics'][] = $this->metric('teaching', count($editable), 'chalkboard-user');
                }
                $data['label'] = $this->label($editable ? 'trainer' : 'staff');
                $data['title'] = $this->label($editable ? 'teachhub' : 'staffhub');
                $recent = course_get_recent_courses(null, 1);
                $last = reset($recent);
                if ($last && isset($courses[$last->id])) {
                    $course = $courses[$last->id];
                    $context = \context_course::instance($course->id);
                    $data['title'] = format_string($course->fullname, true, ['context' => $context]);
                    $data['label'] .= ' · ' . $this->label('last');
                    $data['url'] = new \moodle_url('/course/view.php', ['id' => $course->id]);
                    $data['action'] = $this->label('resume2');
                    $percent = \core_completion\progress::get_course_progress_percentage($course);
                    if ($percent !== null) {
                        $data['tracked'] = true;
                        $data['percent'] = (int)round($percent);
                    }
                } else if ($courses) {
                    $data['url'] = new \moodle_url('/my/courses.php');
                    $data['action'] = $this->label('courses');
                }
            }
        }
        return $header . $this->render_from_template('theme_iwan/portal', $data);
    }

    /** Only used when there is no uploaded course cover. */
    public function get_generated_image_for_id($id) {
        return 'data:image/svg+xml;base64,' . base64_encode($this->get_generated_svg_for_id((int)$id));
    }

    /** Stable artwork per course. Only internal constants enter the SVG. */
    public function get_generated_svg_for_id(int $id): string {
        $palettes = [
            ['#194654', '#70cbb8', '#39858a', '#ffcc80'],
            ['#623947', '#f4ad80', '#ae6060', '#ffe4ae'],
            ['#273958', '#a8c8ed', '#526d9c', '#ffe2a3'],
            ['#194d49', '#c4dfac', '#4b9178', '#fbd9a7'],
            ['#4e4061', '#dfbed2', '#8e7196', '#ffd39e'],
        ];
        [$base, $light, $mid, $sun] = $palettes[abs($id) % count($palettes)];
        // A book, a learning curve and a video lesson.
        $motifs = [
            '<path fill="' . $mid . '" d="M0 180V135L400 94V180Z"/>' .
            '<path fill="' . $light . '" d="M65 70Q126 58 180 89V164Q130 136 65 146ZM190 89Q229 67 294 77V146Q234 136 190 164Z"/>' .
            '<path fill="' . $sun . '" d="M90 73h18v47l-9-8-9 8Z"/>',
            '<path fill="' . $mid . '" d="M0 180V165L111 124L192 136L320 60L400 75V180Z"/>' .
            '<path fill="' . $light . '" d="M120 180v-35h37v35zm61 0v-57h37v57zm61 0v-86h37v86zm61 0V64h37v116Z"/>' .
            '<path fill="none" stroke="' . $sun . '" stroke-width="6" d="M109 118L168 86L211 93L320 28"/>',
            '<rect x="94" y="26" width="194" height="127" rx="12" fill="' . $mid . '" stroke="' . $light . '" stroke-width="5"/>' .
            '<path fill="' . $sun . '" d="M173 58V119L222 89Z"/>' .
            '<path fill="' . $light . '" d="M71 157H311L297 169H85Z"/>',
        ];
        $x = [321, 68, 327][abs($id) % 3];
        return '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="180" viewBox="0 0 400 180">' .
            '<rect width="400" height="180" fill="' . $base . '"/>' .
            '<circle cx="' . $x . '" cy="62" r="37" fill="' . $sun . '"/>' .
            '<circle cx="' . $x . '" cy="62" r="52" stroke="' . $light . '" fill="none" opacity=".55"/>' .
            $motifs[abs($id) % 3] . '</svg>';
    }
}
