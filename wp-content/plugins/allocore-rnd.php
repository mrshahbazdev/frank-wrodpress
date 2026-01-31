<?php
/**
 * Plugin Name:  allocore R&D Board (Standalone)
 * Description:  R&D board with CPT, meta, scoring, statuses, versioning, re-open, roles, and a full front-end (shortcode [allocore_rnd_board]).
 * Version:      1.0.1
 * Author:       allocore
 * License:      GPL-2.0+
 * Text Domain:  allocore-rnd
 */

if (!defined('ABSPATH')) exit;

class Allocore_RND_Standalone {

    const CPT = 'allocore_project';
    const CAP_READ_BOARD = 'read_allocore_board';
    const CAP_SUBMIT = 'allocore_submit_project';
    const NONCE_FIELD = 'allocore_rnd_nonce';
    const NONCE_ACTION = 'allocore_rnd_action';

    // Brand colors
    const COLOR_PRIMARY = '#0094AF'; // allocore blue
    const COLOR_ACCENT  = '#FF9200'; // allocore orange
    const COLOR_GREEN   = '#28a745';
    const COLOR_GREY    = '#6c757d';
    const COLOR_YELLOW  = '#ffc107';
    const COLOR_TURQUOISE = '#17a2b8';
    const COLOR_PURPLE  = '#6f42c1';
    const COLOR_ORANGE  = '#fd7e14';

    public function __construct() {
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

        add_action('init', [$this, 'register_cpt']);
        add_action('init', [$this, 'register_meta_fields']);
        add_action('init', [$this, 'register_roles_and_caps']);

        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_'.self::CPT, [$this, 'save_meta_box'], 10, 2);
        add_action('save_post_'.self::CPT, [$this, 'on_save_project'], 20, 3);

        // Admin list customization
        add_filter('manage_' . self::CPT . '_posts_columns', [$this, 'admin_columns']);
        add_action('manage_' . self::CPT . '_posts_custom_column', [$this, 'admin_column_content'], 10, 2);
        add_filter('manage_edit-' . self::CPT . '_sortable_columns', [$this, 'admin_sortable_columns']);
        add_action('pre_get_posts', [$this, 'admin_orderby_score']);
        add_filter('post_row_actions', [$this, 'add_reopen_row_action'], 10, 2);
        add_action('admin_post_allocore_reopen', [$this, 'handle_reopen_action']);

        // Shortcode & assets
        add_shortcode('allocore_rnd_board', [$this, 'shortcode_board']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_head', [$this, 'admin_css']);

        // Front-end form handlers (logged-in only)
        add_action('admin_post_allocore_rnd_new',        [$this, 'handle_new_project']);
        add_action('admin_post_allocore_rnd_dev_update', [$this, 'handle_dev_update']);
        add_action('admin_post_allocore_rnd_vote_a',     [$this, 'handle_vote_a']);
        add_action('admin_post_allocore_rnd_vote_b',     [$this, 'handle_vote_b']);
        add_action('admin_post_allocore_rnd_boss',       [$this, 'handle_boss_approval']);
        add_action('admin_post_allocore_rnd_accept',     [$this, 'handle_owner_accept']);
        add_action('admin_post_allocore_rnd_reopen_fe',  [$this, 'handle_reopen_front']);
    }

    /* Activation / Deactivation */
    public function activate() {
        $this->register_cpt();
        $this->register_roles_and_caps();
        flush_rewrite_rules();
    }
    public function deactivate() {
        flush_rewrite_rules();
    }

    /* CPT & Meta */
    public function register_cpt() {
        $labels = [
            'name'               => __('R&D Projects', 'allocore-rnd'),
            'singular_name'      => __('R&D Project', 'allocore-rnd'),
            'add_new'            => __('Add New', 'allocore-rnd'),
            'add_new_item'       => __('Add New R&D Project', 'allocore-rnd'),
            'edit_item'          => __('Edit R&D Project', 'allocore-rnd'),
            'new_item'           => __('New R&D Project', 'allocore-rnd'),
            'view_item'          => __('View R&D Project', 'allocore-rnd'),
            'search_items'       => __('Search R&D Projects', 'allocore-rnd'),
            'not_found'          => __('No projects found', 'allocore-rnd'),
            'not_found_in_trash' => __('No projects found in Trash', 'allocore-rnd'),
            'menu_name'          => __('R&D Projects', 'allocore-rnd'),
        ];

        $caps = [
            'edit_post'          => "edit_" . self::CPT,
            'read_post'          => "read_" . self::CPT,
            'delete_post'        => "delete_" . self::CPT,
            'edit_posts'         => "edit_" . self::CPT . "s",
            'edit_others_posts'  => "edit_others_" . self::CPT . "s",
            'publish_posts'      => "publish_" . self::CPT . "s",
            'read_private_posts' => "read_private_" . self::CPT . "s",
            'delete_posts'       => "delete_" . self::CPT . "s",
            'delete_private_posts'=> "delete_private_" . self::CPT . "s",
            'delete_published_posts'=> "delete_published_" . self::CPT . "s",
            'delete_others_posts'=> "delete_others_" . self::CPT . "s",
            'edit_private_posts' => "edit_private_" . self::CPT . "s",
            'edit_published_posts'=> "edit_published_" . self::CPT . "s",
        ];

        register_post_type(self::CPT, [
            'labels' => $labels,
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-lightbulb',
            'supports' => ['title', 'author'],
            'capability_type' => [self::CPT, self::CPT . 's'],
            'map_meta_cap' => true,
            'capabilities' => $caps,
            'has_archive' => false,
            'rewrite' => false,
            'show_in_rest' => true,
        ]);
    }

    public function register_meta_fields() {
        $this->reg_meta('project_id', 'string');
        $this->reg_meta('project_name', 'string');
        $this->reg_meta('goal', 'string');
        $this->reg_meta('problem', 'string');
        $this->reg_meta('submitter', 'integer');
        $this->reg_meta('proposed_solution', 'string');
        $this->reg_meta('dev_assessment', 'string');
        $this->reg_meta('feasibility', 'number');
        $this->reg_meta('priority', 'integer');
        $this->reg_meta('vote_member_a', 'integer');
        $this->reg_meta('vote_member_b', 'integer');
        $this->reg_meta('dev_duration_days', 'integer');
        $this->reg_meta('score', 'number');
        $this->reg_meta('boss_approval', 'integer');
        $this->reg_meta('planned_start', 'string');
        $this->reg_meta('actual_start', 'string');
        $this->reg_meta('forecast_end', 'string');
        $this->reg_meta('dev_complete', 'integer');
        $this->reg_meta('owner_acceptance', 'integer');
        $this->reg_meta('status', 'string');
        $this->reg_meta('version', 'integer');
        $this->reg_meta('parent_project', 'integer');
    }
    private function reg_meta($key, $type='string') {
        register_post_meta(self::CPT, $key, [
            'type'              => $type,
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => null,
            'auth_callback'     => function() { return current_user_can('edit_posts'); }
        ]);
    }

    /* Roles / Caps */
    public function register_roles_and_caps() {
        $cap = self::CAP_READ_BOARD;

        add_role('allocore_boss',   'allocore Boss',   ['read' => true, $cap => true, self::CAP_SUBMIT => true]);
        add_role('allocore_dev',    'allocore Dev',    ['read' => true, $cap => true, self::CAP_SUBMIT => true]);
        add_role('allocore_owner',  'allocore Owner',  ['read' => true, $cap => true, self::CAP_SUBMIT => true]);
        add_role('allocore_member', 'allocore Member', ['read' => true, $cap => true, self::CAP_SUBMIT => true]);

        $roles_manage = ['administrator','editor','allocore_boss','allocore_dev','allocore_owner'];
        $caps = [
            "edit_" . self::CPT, "read_" . self::CPT, "delete_" . self::CPT,
            "edit_" . self::CPT . "s", "edit_others_" . self::CPT . "s",
            "publish_" . self::CPT . "s", "read_private_" . self::CPT . "s",
            "delete_" . self::CPT . "s", "delete_private_" . self::CPT . "s",
            "delete_published_" . self::CPT . "s", "delete_others_" . self::CPT . "s",
            "edit_private_" . self::CPT . "s", "edit_published_" . self::CPT . "s"
        ];
        foreach ($roles_manage as $role_name) {
            $role = get_role($role_name);
            if ($role) {
                foreach ($caps as $c) $role->add_cap($c);
                $role->add_cap($cap);
                $role->add_cap(self::CAP_SUBMIT);
            }
        }
        $role = get_role('allocore_member');
        if ($role) {
            $role->add_cap($cap);
            $role->add_cap(self::CAP_SUBMIT);
        }
    }

    /* Admin Meta Box */
    public function add_meta_boxes() {
        add_meta_box('allocore_rnd_box', __('R&D Data', 'allocore-rnd'), [$this, 'render_meta_box'], self::CPT, 'normal', 'default');
    }

    public function render_meta_box($post) {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD);
        $g = function($k,$d=''){ $v=get_post_meta($post->ID,$k,true); return $v!==''?$v:$d; };
        ?>
        <style>
            .allocore-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;}
            .allocore-grid label{display:block;font-weight:600;margin-bottom:4px;}
            .allocore-row{margin-bottom:8px;}
            .allocore-info{font-size:12px;color:#555;}
        </style>
        <div class="allocore-grid">
            <div class="allocore-row">
                <label>Project ID</label>
                <input type="text" readonly class="widefat" value="<?php echo esc_attr($g('project_id'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Version</label>
                <input type="number" name="version" class="widefat" value="<?php echo esc_attr($g('version',1));?>"/>
            </div>

            <div class="allocore-row">
                <label>Project name</label>
                <input type="text" name="project_name" class="widefat" value="<?php echo esc_attr($g('project_name'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Submitter (user ID)</label>
                <input type="number" name="submitter" class="widefat" value="<?php echo esc_attr($g('submitter'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Goal</label>
                <textarea name="goal" class="widefat" rows="3"><?php echo esc_textarea($g('goal'));?></textarea>
            </div>
            <div class="allocore-row">
                <label>Problem</label>
                <textarea name="problem" class="widefat" rows="3"><?php echo esc_textarea($g('problem'));?></textarea>
            </div>

            <div class="allocore-row">
                <label>Proposed solution (submitter)</label>
                <textarea name="proposed_solution" class="widefat" rows="3"><?php echo esc_textarea($g('proposed_solution'));?></textarea>
            </div>
            <div class="allocore-row">
                <label>Dev assessment</label>
                <textarea name="dev_assessment" class="widefat" rows="3"><?php echo esc_textarea($g('dev_assessment'));?></textarea>
            </div>

            <div class="allocore-row">
                <label>Feasibility (1–5)</label>
                <input type="number" min="1" max="5" name="feasibility" class="widefat" value="<?php echo esc_attr($g('feasibility'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Priority (1=necessary, 2=urgent, 3=very urgent/important)</label>
                <input type="number" min="1" max="3" name="priority" class="widefat" value="<?php echo esc_attr($g('priority'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Team vote A (0/1/2)</label>
                <input type="number" min="0" max="2" name="vote_member_a" class="widefat" value="<?php echo esc_attr($g('vote_member_a'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Team vote B (0/1/2)</label>
                <input type="number" min="0" max="2" name="vote_member_b" class="widefat" value="<?php echo esc_attr($g('vote_member_b'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Estimated duration (days)</label>
                <input type="number" min="0" name="dev_duration_days" class="widefat" value="<?php echo esc_attr($g('dev_duration_days'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Score (auto)</label>
                <input type="text" readonly class="widefat" value="<?php echo esc_attr($g('score'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Boss approval (0=Queue, 1=Build)</label>
                <input type="number" min="0" max="1" name="boss_approval" class="widefat" value="<?php echo esc_attr($g('boss_approval',0));?>"/>
            </div>
            <div class="allocore-row">
                <label>Status (auto)</label>
                <input type="text" readonly class="widefat" value="<?php echo esc_attr($g('status','submitted'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Planned start (YYYY-MM-DD)</label>
                <input type="text" name="planned_start" class="widefat" value="<?php echo esc_attr($g('planned_start'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Actual start (YYYY-MM-DD)</label>
                <input type="text" name="actual_start" class="widefat" value="<?php echo esc_attr($g('actual_start'));?>"/>
            </div>

            <div class="allocore-row">
                <label>Forecast end (YYYY-MM-DD)</label>
                <input type="text" name="forecast_end" class="widefat" value="<?php echo esc_attr($g('forecast_end'));?>"/>
            </div>
            <div class="allocore-row">
                <label>Dev complete?</label>
                <select name="dev_complete" class="widefat">
                    <option value="0" <?php selected($g('dev_complete',0),0);?>>No</option>
                    <option value="1" <?php selected($g('dev_complete',0),1);?>>Yes</option>
                </select>
            </div>

            <div class="allocore-row">
                <label>Owner acceptance?</label>
                <select name="owner_acceptance" class="widefat">
                    <option value="0" <?php selected($g('owner_acceptance',0),0);?>>No</option>
                    <option value="1" <?php selected($g('owner_acceptance',0),1);?>>Yes</option>
                </select>
            </div>
            <div class="allocore-row">
                <label>Parent project (ID)</label>
                <input type="number" name="parent_project" class="widefat" value="<?php echo esc_attr($g('parent_project'));?>"/>
                <div class="allocore-info">Use admin action “Re-open as new version” to duplicate automatically.</div>
            </div>
        </div>
        <?php
    }

    public function save_meta_box($post_id, $post) {
        if (!isset($_POST[self::NONCE_FIELD]) || !wp_verify_nonce($_POST[self::NONCE_FIELD], self::NONCE_ACTION)) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $fields = [
            'project_name'      => 'sanitize_text_field',
            'goal'              => 'wp_kses_post',
            'problem'           => 'wp_kses_post',
            'submitter'         => 'intval',
            'proposed_solution' => 'wp_kses_post',
            'dev_assessment'    => 'wp_kses_post',
            'feasibility'       => 'intval',
            'priority'          => 'intval',
            'vote_member_a'     => 'intval',
            'vote_member_b'     => 'intval',
            'dev_duration_days' => 'intval',
            'boss_approval'     => 'intval',
            'planned_start'     => 'sanitize_text_field',
            'actual_start'      => 'sanitize_text_field',
            'forecast_end'      => 'sanitize_text_field',
            'dev_complete'      => 'intval',
            'owner_acceptance'  => 'intval',
            'version'           => 'intval',
            'parent_project'    => 'intval'
        ];
        foreach ($fields as $k=>$cb) {
            if (isset($_POST[$k])) {
                $val = call_user_func($cb, $_POST[$k]);
                update_post_meta($post_id, $k, $val);
            }
        }
        if (!empty($_POST['project_name'])) {
            remove_action('save_post_'.self::CPT, [$this,'save_meta_box'], 10);
            wp_update_post(['ID'=>$post_id,'post_title'=>sanitize_text_field($_POST['project_name'])]);
            add_action('save_post_'.self::CPT, [$this,'save_meta_box'], 10, 2);
        }
    }

    /* Auto: ID, Score, Status, Version */
    public function on_save_project($post_id, $post, $update) {
        if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;

        $pid = get_post_meta($post_id, 'project_id', true);
        if (empty($pid)) update_post_meta($post_id, 'project_id', 'ALC-' . date('Y') . '-' . $post_id);

        $version = get_post_meta($post_id, 'version', true);
        if (empty($version)) update_post_meta($post_id, 'version', 1);

        $P = max(1, min(3, intval(get_post_meta($post_id, 'priority', true))));
        $V1= max(0, min(2, intval(get_post_meta($post_id, 'vote_member_a', true))));
        $V2= max(0, min(2, intval(get_post_meta($post_id, 'vote_member_b', true))));
        $V = max(0, min(4, $V1 + $V2));
        $F = max(1, min(5, intval(get_post_meta($post_id, 'feasibility', true))));
        $D = max(0, intval(get_post_meta($post_id, 'dev_duration_days', true)));

        $score = ($P * 10) + ($V * 4) + ($F * 5) - (log($D + 1) * 7);
        update_post_meta($post_id, 'score', round($score, 2));

        $approve        = intval(get_post_meta($post_id, 'boss_approval', true));
        $planned_start  = get_post_meta($post_id, 'planned_start', true);
        $actual_start   = get_post_meta($post_id, 'actual_start', true);
        $dev_complete   = intval(get_post_meta($post_id, 'dev_complete', true));
        $accepted       = intval(get_post_meta($post_id, 'owner_acceptance', true));

        $status = 'submitted';
        if ($approve === 1)                         $status = 'approved';
        if (!empty($planned_start))                 $status = 'scheduled';
        if (!empty($actual_start))                  $status = 'in_progress';
        if ($dev_complete === 1 && $accepted == 0)  $status = 'acceptance';
        if ($dev_complete === 1 && $accepted == 1)  $status = 'closed';

        update_post_meta($post_id, 'status', $status);
    }

    /* Admin List UI */
    public function admin_columns($cols) {
        $new = [];
        $new['cb'] = $cols['cb'];
        $new['title'] = __('Project', 'allocore-rnd');
        $new['score'] = __('Score', 'allocore-rnd');
        $new['priority'] = __('Priority', 'allocore-rnd');
        $new['status'] = __('Status', 'allocore-rnd');
        $new['version'] = __('Version', 'allocore-rnd');
        $new['submitter'] = __('Owner', 'allocore-rnd');
        $new['date'] = $cols['date'];
        return $new;
    }
    public function admin_column_content($col, $post_id) {
        switch ($col) {
            case 'score':
                $score = get_post_meta($post_id, 'score', true);
                echo esc_html($score !== '' ? $score : '-');
                break;
            case 'priority':
                $p = get_post_meta($post_id, 'priority', true);
                echo esc_html($p ?: '-');
                break;
            case 'status':
                $status = get_post_meta($post_id, 'status', true);
                $label = $this->status_label($status);
                $class = $this->status_class($status);
                echo '<span class="allocore-badge ' . esc_attr($class) . '">' . esc_html($label) . '</span>';
                break;
            case 'version':
                $v = get_post_meta($post_id, 'version', true);
                echo esc_html($v ?: '1');
                break;
            case 'submitter':
                $user_id = get_post_meta($post_id, 'submitter', true);
                $user = $user_id ? get_user_by('id', $user_id) : null;
                echo $user ? esc_html($user->display_name) : '-';
                break;
        }
    }
    public function admin_sortable_columns($cols) {
        $cols['score'] = 'score';
        return $cols;
    }
    public function admin_orderby_score($query) {
        if (!is_admin() || !$query->is_main_query()) return;
        if ($query->get('post_type') !== self::CPT) return;
        if ($query->get('orderby') === 'score') {
            $query->set('meta_key', 'score');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'DESC');
        }
    }
    public function add_reopen_row_action($actions, $post) {
        if ($post->post_type !== self::CPT) return $actions;
        if (!current_user_can('edit_post', $post->ID)) return $actions;
        $url = wp_nonce_url(admin_url('admin-post.php?action=allocore_reopen&post=' . $post->ID), 'allocore_reopen_' . $post->ID);
        $actions['allocore_reopen'] = '<a href="' . esc_url($url) . '">' . esc_html__('Re-open as new version', 'allocore-rnd') . '</a>';
        return $actions;
    }
    public function handle_reopen_action() {
        if (!is_user_logged_in()) wp_die('Unauthorized');
        $post_id = isset($_GET['post']) ? intval($_GET['post']) : 0;
        if (!$post_id || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'allocore_reopen_' . $post_id)) wp_die('Invalid request');
        if (!current_user_can('edit_post', $post_id)) wp_die('No permission');

        $new_id = $this->duplicate_project_as_new_version($post_id);
        if ($new_id) {
            wp_safe_redirect(admin_url('post.php?post=' . $new_id . '&action=edit'));
        } else {
            wp_safe_redirect(admin_url('edit.php?post_type=' . self::CPT));
        }
        exit;
    }
    private function duplicate_project_as_new_version($post_id) {
        $post = get_post($post_id);
        if (!$post || $post->post_type !== self::CPT) return false;

        $new_id = wp_insert_post([
            'post_type'   => self::CPT,
            'post_title'  => $post->post_title,
            'post_status' => 'publish',
            'post_author' => get_current_user_id()
        ]);
        if (is_wp_error($new_id)) return false;

        $copy = ['project_name','goal','problem','submitter','proposed_solution'];
        foreach ($copy as $f) {
            $val = get_post_meta($post_id, $f, true);
            if ($val !== '') update_post_meta($new_id, $f, $val);
        }
        $old_version = intval(get_post_meta($post_id, 'version', true));
        update_post_meta($new_id, 'version', $old_version ? $old_version + 1 : 2);
        update_post_meta($new_id, 'parent_project', $post_id);

        $reset = [
            'feasibility','dev_duration_days','dev_assessment','vote_member_a','vote_member_b',
            'planned_start','actual_start','forecast_end','dev_complete','owner_acceptance',
            'boss_approval','score','status'
        ];
        foreach ($reset as $f){ delete_post_meta($new_id, $f); }

        return $new_id;
    }

    /* UI Helpers */
    private function status_label($status) {
        $map = [
            'submitted'    => 'Submitted',
            'approved'     => 'Approved',
            'scheduled'    => 'Scheduled',
            'in_progress'  => 'In progress',
            'dev_complete' => 'Dev complete',
            'acceptance'   => 'Acceptance',
            'closed'       => 'Closed',
            'reopened'     => 'Re-opened',
        ];
        return $map[$status] ?? 'Submitted';
    }
    private function status_class($status) {
        $map = [
            'submitted'    => 'badge-grey',
            'approved'     => 'badge-blue',
            'scheduled'    => 'badge-purple',
            'in_progress'  => 'badge-orange',
            'dev_complete' => 'badge-turquoise',
            'acceptance'   => 'badge-yellow',
            'closed'       => 'badge-green',
            'reopened'     => 'badge-accent',
        ];
        return $map[$status] ?? 'badge-grey';
    }

    /* Front-end Shortcode & Assets */
    public function enqueue_assets() {
        $css = "
        .allocore-board{font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;}
        .allocore-actions a.button{display:inline-block;margin-right:6px;margin-bottom:6px;padding:6px 10px;border-radius:4px;background:#f1f1f1;text-decoration:none;}
        .allocore-table{width:100%;border-collapse:collapse;margin:14px 0;}
        .allocore-table th,.allocore-table td{border:1px solid #e5e5e5;padding:8px;vertical-align:top;}
        .allocore-table th{background:#fafafa;}
        .allocore-badge{display:inline-block;padding:2px 8px;border-radius:12px;color:#fff;font-size:12px;line-height:1.6;font-weight:600;}
        .badge-blue{background:".self::COLOR_PRIMARY.";}
        .badge-accent{background:".self::COLOR_ACCENT.";}
        .badge-green{background:".self::COLOR_GREEN.";}
        .badge-grey{background:".self::COLOR_GREY.";}
        .badge-yellow{background:".self::COLOR_YELLOW.";color:#222;}
        .badge-turquoise{background:".self::COLOR_TURQUOISE.";}
        .badge-purple{background:".self::COLOR_PURPLE.";}
        .badge-orange{background:".self::COLOR_ORANGE.";}
        .allocore-form{border:1px solid #e5e5e5;padding:12px;border-radius:6px;margin:16px 0;background:#fff;}
        .allocore-form h3{margin-top:0;}
        .allocore-form label{display:block;font-weight:600;margin:8px 0 4px;}
        .allocore-form input[type=text],.allocore-form input[type=number],.allocore-form textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}
        .allocore-btn{background:".self::COLOR_PRIMARY.";color:#fff;border:none;padding:8px 14px;border-radius:4px;cursor:pointer;}
        .allocore-btn.secondary{background:#666;}
        .allocore-note{font-size:12px;color:#666;}
        .allocore-alert{padding:10px 12px;border-radius:4px;margin:10px 0;}
        .allocore-alert.success{background:#e9f7ef;border:1px solid #c8e6c9;}
        .allocore-alert.error{background:#fdecea;border:1px solid #f5c6cb;}
        ";
        wp_register_style('allocore_rnd_css', false);
        wp_enqueue_style('allocore_rnd_css');
        wp_add_inline_style('allocore_rnd_css', $css);
    }

    public function shortcode_board($atts) {
        if (!is_user_logged_in() || !current_user_can(self::CAP_READ_BOARD)) {
            return '<div class="allocore-board"><p>You must be logged in and have access to view this board.</p></div>';
        }

        $current = wp_get_current_user();
        $is_admin = current_user_can('administrator');
        $is_boss  = current_user_can('allocore_boss') || $is_admin;
        $is_dev   = current_user_can('allocore_dev')  || $is_admin;
        $can_submit = current_user_can(self::CAP_SUBMIT);

        // Flash message
        $msg_html = '';
        if (!empty($_GET['allocore_msg'])) {
            $safe = sanitize_text_field($_GET['allocore_msg']);
            $class = (strpos($safe,'error:')===0) ? 'error' : 'success';
            $msg_html = '<div class="allocore-alert '.$class.'">'.esc_html($safe).'</div>';
        }

        // Query projects by score desc, priority desc, date desc
        $q = new WP_Query([
            'post_type' => self::CPT,
            'posts_per_page' => -1,
            'meta_key' => 'score',
            'orderby' => [
                'meta_value_num' => 'DESC',
                'priority_clause' => 'DESC',
                'date' => 'DESC'
            ],
            'meta_query' => [
                'priority_clause' => [
                    'key' => 'priority',
                    'compare' => 'EXISTS'
                ]
            ]
        ]);

        ob_start();
        ?>
        <div class="allocore-board">
            <h2>allocore R&amp;D Board</h2>
            <?php echo $msg_html; ?>

            <?php if ($can_submit): ?>
                <?php $this->render_new_project_form(); ?>
            <?php endif; ?>

            <table class="allocore-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project</th>
                        <th>Priority</th>
                        <th>Votes (A/B)</th>
                        <th>Feas.</th>
                        <th>Days</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Dates (Plan/Start/End)</th>
                        <th>Version</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($q->have_posts()): while($q->have_posts()): $q->the_post();
                    $post_id = get_the_ID();
                    $project_id = get_post_meta($post_id,'project_id',true);
                    $pname = get_post_meta($post_id,'project_name',true);
                    $priority = intval(get_post_meta($post_id,'priority',true));
                    $vote_a = get_post_meta($post_id,'vote_member_a',true);
                    $vote_b = get_post_meta($post_id,'vote_member_b',true);
                    $feas = get_post_meta($post_id,'feasibility',true);
                    $days = get_post_meta($post_id,'dev_duration_days',true);
                    $score = get_post_meta($post_id,'score',true);
                    $status = get_post_meta($post_id,'status',true);
                    $v = get_post_meta($post_id,'version',true);
                    $plan = get_post_meta($post_id,'planned_start',true);
                    $start= get_post_meta($post_id,'actual_start',true);
                    $end  = get_post_meta($post_id,'forecast_end',true);
                    $submitter = intval(get_post_meta($post_id,'submitter',true));

                    $is_owner = (get_current_user_id() === $submitter) || $is_boss || $is_admin;

                    // Build action URLs
                    $base = remove_query_arg(['allocore_edit','pid','allocore_msg']);
                    $dev_url    = esc_url(add_query_arg(['allocore_edit'=>'dev','pid'=>$post_id], $base));
                    $votea_url  = esc_url(add_query_arg(['allocore_edit'=>'votea','pid'=>$post_id], $base));
                    $voteb_url  = esc_url(add_query_arg(['allocore_edit'=>'voteb','pid'=>$post_id], $base));
                    $boss_url   = esc_url(add_query_arg(['allocore_edit'=>'boss','pid'=>$post_id], $base));
                    $accept_url = esc_url(add_query_arg(['allocore_edit'=>'accept','pid'=>$post_id], $base));
                    $reopen_url = esc_url(wp_nonce_url(admin_url('admin-post.php?action=allocore_reopen&post='.$post_id), 'allocore_reopen_' . $post_id));
                    ?>
                    <tr>
                        <td><?php echo esc_html($project_id ?: $post_id); ?></td>
                        <td>
                            <strong><?php echo esc_html($pname ?: get_the_title()); ?></strong>
                            <div class="allocore-note">
                                Goal: <?php echo esc_html(wp_trim_words(get_post_meta($post_id,'goal',true), 14)); ?>
                            </div>
                        </td>
                        <td><?php echo esc_html($priority ?: '-'); ?></td>
                        <td><?php echo esc_html(($vote_a!==''?$vote_a:'-') . ' / ' . ($vote_b!==''?$vote_b:'-')); ?></td>
                        <td><?php echo esc_html($feas ?: '-'); ?></td>
                        <td><?php echo esc_html($days !== '' ? $days : '-'); ?></td>
                        <td><strong><?php echo esc_html($score !== '' ? $score : '-'); ?></strong></td>
                        <td><span class="allocore-badge <?php echo esc_attr($this->status_class($status)); ?>"><?php echo esc_html($this->status_label($status)); ?></span></td>
                        <td>
                            <div>Plan: <?php echo esc_html($plan ?: '-'); ?></div>
                            <div>Start: <?php echo esc_html($start ?: '-'); ?></div>
                            <div>End: <?php echo esc_html($end ?: '-'); ?></div>
                        </td>
                        <td><?php echo esc_html($v ?: '1'); ?></td>
                        <td class="allocore-actions">
                            <?php if ($is_dev): ?>
                                <a class="button" href="<?php echo $dev_url; ?>">Dev update</a>
                            <?php endif; ?>
                            <?php if (current_user_can('allocore_member') || $is_admin): ?>
                                <a class="button" href="<?php echo $votea_url; ?>">Vote A</a>
                                <a class="button" href="<?php echo $voteb_url; ?>">Vote B</a>
                            <?php endif; ?>
                            <?php if ($is_boss): ?>
                                <a class="button" href="<?php echo $boss_url; ?>">Boss approval</a>
                            <?php endif; ?>
                            <?php if ($is_owner): ?>
                                <a class="button" href="<?php echo $accept_url; ?>">Owner acceptance</a>
                            <?php endif; ?>
                            <?php if ($is_dev || $is_boss): ?>
                                <a class="button" href="<?php echo $reopen_url; ?>">Re-open</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; wp_reset_postdata(); else: ?>
                    <tr><td colspan="11">No projects yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>

            <?php
            // Inline edit forms based on query param
            if (!empty($_GET['allocore_edit']) && !empty($_GET['pid'])) {
                $edit = sanitize_text_field($_GET['allocore_edit']);
                $pid = intval($_GET['pid']);
                if (get_post_type($pid) === self::CPT) {
                    switch($edit) {
                        case 'dev':   if ($is_dev)  $this->render_dev_form($pid); break;
                        case 'votea': if (current_user_can('allocore_member') || $is_admin) $this->render_vote_form($pid,'A'); break;
                        case 'voteb': if (current_user_can('allocore_member') || $is_admin) $this->render_vote_form($pid,'B'); break;
                        case 'boss':  if ($is_boss) $this->render_boss_form($pid); break;
                        case 'accept':
                            if ($this->can_accept($pid,$current)) $this->render_accept_form($pid);
                            break;
                    }
                }
            }
            ?>
        </div>
        <?php
        return ob_get_clean();
    }

    private function can_accept($post_id, $current) {
        $submitter = intval(get_post_meta($post_id,'submitter',true));
        return ($current->ID === $submitter) || current_user_can('allocore_boss') || current_user_can('administrator');
    }

    /* Front-end Forms */
    private function render_new_project_form() {
        $action = admin_url('admin-post.php');
        $redirect = esc_url(add_query_arg([], remove_query_arg(['allocore_edit','pid','allocore_msg'])));
        ?>
        <form class="allocore-form" method="post" action="<?php echo $action; ?>">
            <h3>Submit new project</h3>
            <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>
            <input type="hidden" name="action" value="allocore_rnd_new">
            <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">
            <label>Project name</label>
            <input type="text" name="project_name" required>
            <label>Goal</label>
            <textarea name="goal" rows="3" required></textarea>
            <label>Problem</label>
            <textarea name="problem" rows="3" required></textarea>
            <label>Proposed solution (by submitter)</label>
            <textarea name="proposed_solution" rows="3" required></textarea>
            <label>Priority (1=necessary, 2=urgent, 3=very urgent/important)</label>
            <input type="number" name="priority" min="1" max="3" required>
            <div style="margin-top:10px;">
                <button class="allocore-btn" type="submit">Create project</button>
            </div>
            <div class="allocore-note">After submission, developer and team can add estimates and votes.</div>
        </form>
        <?php
    }

    private function render_dev_form($post_id) {
        $g=function($k,$d='')use($post_id){$v=get_post_meta($post_id,$k,true);return $v!==''?$v:$d;};
        $action = admin_url('admin-post.php');
        $redirect = esc_url(add_query_arg([], remove_query_arg(['allocore_edit','pid','allocore_msg'])));
        ?>
        <form class="allocore-form" method="post" action="<?php echo $action; ?>">
            <h3>Developer update for: <?php echo esc_html(get_post_meta($post_id,'project_name',true) ?: get_the_title($post_id));?></h3>
            <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>
            <input type="hidden" name="action" value="allocore_rnd_dev_update">
            <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
            <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">
            <label>Dev assessment</label>
            <textarea name="dev_assessment" rows="3"><?php echo esc_textarea($g('dev_assessment'));?></textarea>
            <label>Feasibility (1–5)</label>
            <input type="number" name="feasibility" min="1" max="5" value="<?php echo esc_attr($g('feasibility'));?>">
            <label>Estimated duration (days)</label>
            <input type="number" name="dev_duration_days" min="0" value="<?php echo esc_attr($g('dev_duration_days'));?>">
            <label>Planned start (YYYY-MM-DD)</label>
            <input type="text" name="planned_start" value="<?php echo esc_attr($g('planned_start'));?>">
            <label>Actual start (YYYY-MM-DD)</label>
            <input type="text" name="actual_start" value="<?php echo esc_attr($g('actual_start'));?>">
            <label>Forecast end (YYYY-MM-DD)</label>
            <input type="text" name="forecast_end" value="<?php echo esc_attr($g('forecast_end'));?>">
            <label>Dev complete?</label>
            <select name="dev_complete">
                <option value="0" <?php selected($g('dev_complete',0),0);?>>No</option>
                <option value="1" <?php selected($g('dev_complete',0),1);?>>Yes</option>
            </select>
            <div style="margin-top:10px;">
                <button class="allocore-btn" type="submit">Save developer update</button>
                <a class="allocore-btn secondary" href="<?php echo $redirect; ?>">Cancel</a>
            </div>
        </form>
        <?php
    }

    private function render_vote_form($post_id, $which='A') {
        $key = ($which==='A') ? 'vote_member_a' : 'vote_member_b';
        $val = get_post_meta($post_id,$key,true);
        $action = admin_url('admin-post.php');
        $redirect = esc_url(add_query_arg([], remove_query_arg(['allocore_edit','pid','allocore_msg'])));
        $action_name = ($which==='A' ? 'allocore_rnd_vote_a' : 'allocore_rnd_vote_b');
        ?>
        <form class="allocore-form" method="post" action="<?php echo $action; ?>">
            <h3>Team vote <?php echo esc_html($which); ?> for: <?php echo esc_html(get_post_meta($post_id,'project_name',true) ?: get_the_title($post_id));?></h3>
            <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>
            <input type="hidden" name="action" value="<?php echo esc_attr($action_name); ?>">
            <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
            <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">
            <label>Vote (0 = don’t build, 1 = unsure, 2 = build)</label>
            <input type="number" name="vote" min="0" max="2" value="<?php echo esc_attr($val!==''?$val:'');?>">
            <div style="margin-top:10px;">
                <button class="allocore-btn" type="submit">Submit vote <?php echo esc_html($which); ?></button>
                <a class="allocore-btn secondary" href="<?php echo $redirect; ?>">Cancel</a>
            </div>
        </form>
        <?php
    }

    private function render_boss_form($post_id) {
        $approval = intval(get_post_meta($post_id,'boss_approval',true));
        $action = admin_url('admin-post.php');
        $redirect = esc_url(add_query_arg([], remove_query_arg(['allocore_edit','pid','allocore_msg'])));
        ?>
        <form class="allocore-form" method="post" action="<?php echo $action; ?>">
            <h3>Boss approval for: <?php echo esc_html(get_post_meta($post_id,'project_name',true) ?: get_the_title($post_id));?></h3>
            <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>
            <input type="hidden" name="action" value="allocore_rnd_boss">
            <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
            <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">
            <label>Approval</label>
            <select name="boss_approval">
                <option value="0" <?php selected($approval,0);?>>0 - Queue</option>
                <option value="1" <?php selected($approval,1);?>>1 - Build</option>
            </select>
            <div style="margin-top:10px;">
                <button class="allocore-btn" type="submit">Save approval</button>
                <a class="allocore-btn secondary" href="<?php echo $redirect; ?>">Cancel</a>
            </div>
        </form>
        <?php
    }

    private function render_accept_form($post_id) {
        $accepted = intval(get_post_meta($post_id,'owner_acceptance',true));
        $action = admin_url('admin-post.php');
        $redirect = esc_url(add_query_arg([], remove_query_arg(['allocore_edit','pid','allocore_msg'])));
        ?>
        <form class="allocore-form" method="post" action="<?php echo $action; ?>">
            <h3>Owner acceptance for: <?php echo esc_html(get_post_meta($post_id,'project_name',true) ?: get_the_title($post_id));?></h3>
            <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>
            <input type="hidden" name="action" value="allocore_rnd_accept">
            <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
            <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">
            <label>Mark as accepted?</label>
            <select name="owner_acceptance">
                <option value="0" <?php selected($accepted,0);?>>No</option>
                <option value="1" <?php selected($accepted,1);?>>Yes</option>
            </select>
            <div style="margin-top:10px;">
                <button class="allocore-btn" type="submit">Save acceptance</button>
                <a class="allocore-btn secondary" href="<?php echo $redirect; ?>">Cancel</a>
            </div>
        </form>
        <?php
    }

    /* Front-end Form Handlers */
    private function redirect_back_with($message) {
        $back = !empty($_POST['redirect']) ? esc_url_raw($_POST['redirect']) : (!empty($_GET['redirect']) ? esc_url_raw($_GET['redirect']) : (wp_get_referer() ?: home_url()));
        $sep = (strpos($back,'?')!==false) ? '&' : '?';
        wp_safe_redirect($back . $sep . 'allocore_msg=' . rawurlencode($message));
        exit;
    }
    private function check_nonce_or_die() {
        if (!isset($_POST[self::NONCE_FIELD]) || !wp_verify_nonce($_POST[self::NONCE_FIELD], self::NONCE_ACTION)) {
            $this->redirect_back_with('error: Security check failed');
        }
    }

    public function handle_new_project() {
        if (!is_user_logged_in() || !current_user_can(self::CAP_SUBMIT)) $this->redirect_back_with('error: No permission');
        $this->check_nonce_or_die();

        $project_name = sanitize_text_field($_POST['project_name'] ?? '');
        $goal = wp_kses_post($_POST['goal'] ?? '');
        $problem = wp_kses_post($_POST['problem'] ?? '');
        $proposed = wp_kses_post($_POST['proposed_solution'] ?? '');
        $priority = intval($_POST['priority'] ?? 1);
        $priority = max(1, min(3, $priority));

        if (!$project_name || !$goal || !$problem || !$proposed) {
            $this->redirect_back_with('error: Missing required fields');
        }
        $post_id = wp_insert_post([
            'post_type' => self::CPT,
            'post_title'=> $project_name,
            'post_status'=>'publish',
            'post_author'=> get_current_user_id()
        ]);
        if (is_wp_error($post_id)) $this->redirect_back_with('error: Could not create project');

        update_post_meta($post_id,'project_name',$project_name);
        update_post_meta($post_id,'goal',$goal);
        update_post_meta($post_id,'problem',$problem);
        update_post_meta($post_id,'proposed_solution',$proposed);
        update_post_meta($post_id,'priority',$priority);
        update_post_meta($post_id,'submitter', get_current_user_id());

        $this->redirect_back_with('Project created');
    }

    public function handle_dev_update() {
        if (!is_user_logged_in() || !(current_user_can('allocore_dev') || current_user_can('administrator'))) $this->redirect_back_with('error: No permission');
        $this->check_nonce_or_die();

        $post_id = intval($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id)!==self::CPT) $this->redirect_back_with('error: Invalid project');

        $fields = [
            'dev_assessment'    => 'wp_kses_post',
            'feasibility'       => 'intval',
            'dev_duration_days' => 'intval',
            'planned_start'     => 'sanitize_text_field',
            'actual_start'      => 'sanitize_text_field',
            'forecast_end'      => 'sanitize_text_field',
            'dev_complete'      => 'intval'
        ];
        foreach ($fields as $k=>$cb) {
            if (isset($_POST[$k])) update_post_meta($post_id, $k, call_user_func($cb, $_POST[$k]));
        }
        $this->redirect_back_with('Developer update saved');
    }

    public function handle_vote_a()  { $this->handle_vote_generic('vote_member_a'); }
    public function handle_vote_b()  { $this->handle_vote_generic('vote_member_b'); }
    private function handle_vote_generic($key) {
        if (!is_user_logged_in() || !(current_user_can('allocore_member') || current_user_can('administrator'))) $this->redirect_back_with('error: No permission');
        $this->check_nonce_or_die();
        $post_id = intval($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id)!==self::CPT) $this->redirect_back_with('error: Invalid project');
        $vote = intval($_POST['vote'] ?? -1);
        if ($vote < 0 || $vote > 2) $this->redirect_back_with('error: Invalid vote value');
        update_post_meta($post_id, $key, $vote);
        $this->redirect_back_with('Vote saved');
    }

    public function handle_boss_approval() {
        if (!is_user_logged_in() || !(current_user_can('allocore_boss') || current_user_can('administrator'))) $this->redirect_back_with('error: No permission');
        $this->check_nonce_or_die();
        $post_id = intval($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id)!==self::CPT) $this->redirect_back_with('error: Invalid project');
        $approval = intval($_POST['boss_approval'] ?? 0) ? 1 : 0;
        update_post_meta($post_id,'boss_approval',$approval);
        $this->redirect_back_with('Boss approval saved');
    }

    public function handle_owner_accept() {
        if (!is_user_logged_in()) $this->redirect_back_with('error: No permission');
        $this->check_nonce_or_die();
        $post_id = intval($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id)!==self::CPT) $this->redirect_back_with('error: Invalid project');
        $current = wp_get_current_user();
        if (!$this->can_accept($post_id, $current)) $this->redirect_back_with('error: No permission to accept');
        $acc = intval($_POST['owner_acceptance'] ?? 0) ? 1 : 0;
        update_post_meta($post_id,'owner_acceptance',$acc);
        $this->redirect_back_with('Owner acceptance saved');
    }

    public function handle_reopen_front() {
        if (!is_user_logged_in()) wp_die('Unauthorized');
        $post_id = isset($_GET['post']) ? intval($_GET['post']) : 0;
        $redirect = isset($_GET['redirect']) ? esc_url_raw($_GET['redirect']) : (wp_get_referer() ?: home_url());
        if (!$post_id || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'allocore_reopen_fe_' . $post_id)) {
            $this->redirect_back_with('error: Invalid request');
        }
        if (!(current_user_can('allocore_dev') || current_user_can('allocore_boss') || current_user_can('administrator'))) {
            $this->redirect_back_with('error: No permission');
        }
        $new_id = $this->duplicate_project_as_new_version($post_id);
        $this->redirect_back_with($new_id ? 'Project re-opened as new version' : 'error: Could not re-open');
    }

    /* Admin CSS */
    public function admin_css() {
        ?>
        <style>
            .allocore-badge {
                display:inline-block;padding:2px 8px;border-radius:12px;color:#fff;font-size:11px;line-height:1.6;font-weight:600;
            }
            .badge-blue     { background: <?php echo esc_html(self::COLOR_PRIMARY); ?>; }
            .badge-accent   { background: <?php echo esc_html(self::COLOR_ACCENT); ?>; }
            .badge-green    { background: <?php echo esc_html(self::COLOR_GREEN); ?>; }
            .badge-grey     { background: <?php echo esc_html(self::COLOR_GREY); ?>; }
            .badge-yellow   { background: <?php echo esc_html(self::COLOR_YELLOW); ?>; color:#222;}
            .badge-turquoise{ background: <?php echo esc_html(self::COLOR_TURQUOISE); ?>; }
            .badge-purple   { background: <?php echo esc_html(self::COLOR_PURPLE); ?>; }
            .badge-orange   { background: <?php echo esc_html(self::COLOR_ORANGE); ?>; }
        </style>
        <?php
    }
}

new Allocore_RND_Standalone();