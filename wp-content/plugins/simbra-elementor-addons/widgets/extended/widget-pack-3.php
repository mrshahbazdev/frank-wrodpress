<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// 11. Before/After Slider (Simulated CSS)
class Simbra_Before_After extends \Elementor\Widget_Base {
	public function get_name() { return 'simbra_before_after'; }
	public function get_title() { return 'Simbra Before/After'; }
	public function get_icon() { return 'eicon-image-rollover'; }
	public function get_categories() { return [ 'simbra-extended' ]; }
	protected function render() {
		echo '<div class="simbra-ba-slider"><div class="ba-label">Before / After</div></div>';
	}
}

// 12. Vertical Timeline
class Simbra_Timeline extends \Elementor\Widget_Base {
	public function get_name() { return 'simbra_timeline'; }
	public function get_title() { return 'Simbra Timeline'; }
	public function get_icon() { return 'eicon-time-line'; }
	public function get_categories() { return [ 'simbra-extended' ]; }
	protected function render() {
		?>
		<div class="simbra-timeline">
			<div class="tl-item"><span>1995</span> Founded</div>
			<div class="tl-item"><span>2010</span> Expanded to NRW</div>
			<div class="tl-item"><span>2024</span> Digital Transformation</div>
		</div>
		<?php
	}
}

// 13. Icon Checklist
class Simbra_Checklist extends \Elementor\Widget_Base {
	public function get_name() { return 'simbra_checklist'; }
	public function get_title() { return 'Simbra Checklist'; }
	public function get_icon() { return 'eicon-check-circle'; }
	public function get_categories() { return [ 'simbra-extended' ]; }
	protected function render() {
		?>
		<ul class="simbra-checklist">
			<li>✅ ISO Certified</li>
			<li>✅ 24/7 Availability</li>
			<li>✅ Expert Technicians</li>
		</ul>
		<?php
	}
}

// 14. Info Box
class Simbra_Info_Box extends \Elementor\Widget_Base {
	public function get_name() { return 'simbra_info_box'; }
	public function get_title() { return 'Simbra Info Box'; }
	public function get_icon() { return 'eicon-info-box'; }
	public function get_categories() { return [ 'simbra-extended' ]; }
	protected function render() {
		?>
		<div class="simbra-info-box">
			<div class="icon">ℹ️</div>
			<h4>Did you know?</h4>
			<p>Regular maintenance saves lives and money.</p>
		</div>
		<?php
	}
}

// 15. Image Hotspots
class Simbra_Hotspots extends \Elementor\Widget_Base {
	public function get_name() { return 'simbra_hotspots'; }
	public function get_title() { return 'Simbra Hotspots'; }
	public function get_icon() { return 'eicon-image-hotspot'; }
	public function get_categories() { return [ 'simbra-extended' ]; }
	protected function render() {
		echo '<div class="simbra-hotspot-container">Image with Interactive Points</div>';
	}
}
