<?php
/**
 * Plugin Name: Quick Cart Recovery
 * Plugin URI:  https://delwar.gumroad.com/l/quick-cart-recovery
 * Description: Recover lost sales via WhatsApp. Simple, fast, and effective.
 * Version:     1.3.4
 * Author:      Delwar Hossain
 * Text Domain: quick-cart-recovery
 * License:     GPL-2.0+
 * Requires at least: 5.6
 * Requires PHP: 7.2
 */

// Direct access check
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'Quick_Cart_Recovery' ) ) {

    class Quick_Cart_Recovery {

        public function __construct() {
            add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
            add_action( 'admin_init', array( $this, 'register_settings' ) );
        }

        /**
         * 1. Register Admin Menu
         */
        public function register_admin_menu() {
            add_menu_page(
                __( 'Quick Recovery', 'quick-cart-recovery' ),
                __( 'Quick Recovery', 'quick-cart-recovery' ),
                'manage_woocommerce', 
                'quick-cart-recovery-dashboard', // Fixed: Matches plugin slug prefix
                array( $this, 'render_page' ),
                'dashicons-whatsapp',
                58
            );
        }

        /**
         * 2. Register Settings (Fixed Prefix)
         */
        public function register_settings() {
            // Used full slug as prefix to ensure uniqueness as requested by reviewer
            register_setting( 'quick_cart_recovery_group', 'quick_cart_recovery_message', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
        }

        /**
         * 3. Enqueue Assets (Fixed Escaping & Offloading)
         */
        public function enqueue_admin_assets( $hook ) {
            if ( 'toplevel_page_quick-cart-recovery-dashboard' !== $hook ) {
                return;
            }
            
            // Enqueue CSS from file instead of inline (Best Practice)
            wp_enqueue_style( 'quick-cart-recovery-css', plugin_dir_url( __FILE__ ) . 'assets/admin.css', array(), '1.3.4' );
        }

        /**
         * 4. Main Page Render
         */
        public function render_page() {
            if ( ! class_exists( 'WooCommerce' ) ) {
                echo '<div class="notice notice-error"><p>' . esc_html__( 'WooCommerce is required.', 'quick-cart-recovery' ) . '</p></div>';
                return;
            }

            $active_tab = 'dashboard';
            
            // phpcs:disable WordPress.Security.NonceVerification.Recommended
            if ( isset( $_GET['tab'] ) ) { 
                $active_tab = sanitize_key( wp_unslash( $_GET['tab'] ) );
            }
            // phpcs:enable WordPress.Security.NonceVerification.Recommended

            ?>
            
            <div class="wrap qcr-wrap">
                <!-- Top Header -->
                <div class="qcr-header">
                    <div class="qcr-brand">
                        <span class="dashicons dashicons-whatsapp qcr-logo-icon"></span>
                        <h1><?php esc_html_e( 'Quick Cart Recovery', 'quick-cart-recovery' ); ?></h1>
                    </div>
                    <div class="qcr-nav">
                        <a href="?page=quick-cart-recovery-dashboard&tab=dashboard" class="<?php echo $active_tab === 'dashboard' ? 'active' : ''; ?>">
                            <span class="dashicons dashicons-dashboard"></span> <?php esc_html_e( 'Dashboard', 'quick-cart-recovery' ); ?>
                        </a>
                        <a href="?page=quick-cart-recovery-dashboard&tab=settings" class="<?php echo $active_tab === 'settings' ? 'active' : ''; ?>">
                            <span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Settings', 'quick-cart-recovery' ); ?>
                        </a>
                    </div>
                </div>

                <div class="qcr-container">
                    <!-- Main Content -->
                    <div class="qcr-main">
                        <?php 
                        if ( $active_tab === 'dashboard' ) {
                            $this->render_dashboard_tab();
                        } else {
                            $this->render_settings_tab();
                        }
                        ?>
                    </div>

                    <!-- Sidebar -->
                    <div class="qcr-sidebar">
                        <div class="qcr-card qcr-donate-card">
                            <div class="qcr-coffee-icon">☕</div>
                            <h3><?php esc_html_e( 'Support Development', 'quick-cart-recovery' ); ?></h3>
                            <p><?php esc_html_e( 'If you like this free plugin, consider buying us a coffee!', 'quick-cart-recovery' ); ?></p>
                            <a href="http://buymeacoffee.com/dukaan" target="_blank" rel="noopener noreferrer" class="qcr-btn-donate">
                                <?php esc_html_e( 'Donate Now', 'quick-cart-recovery' ); ?>
                            </a>
                        </div>

                        <div class="qcr-card qcr-pro-card">
                            <div class="qcr-pro-header">
                                <div class="qcr-pro-title">
                                    <span class="dashicons dashicons-rocket" style="color:#e11d48; margin-right:5px;"></span>
                                    <h3><?php esc_html_e( 'PRO Version Features', 'quick-cart-recovery' ); ?></h3>
                                </div>
                                <a href="https://delwar.gumroad.com/l/quick-cart-recovery" target="_blank" class="qcr-btn-buy">
                                    <?php esc_html_e( 'BUY PRO VERSION', 'quick-cart-recovery' ); ?>
                                </a>
                            </div>
                            <ul class="qcr-feature-list">
                                <li class="locked">
                                    <span class="dashicons dashicons-lock"></span>
                                    <div><strong><?php esc_html_e( 'Auto-Recovery', 'quick-cart-recovery' ); ?></strong><small><?php esc_html_e( 'Send messages automatically.', 'quick-cart-recovery' ); ?></small></div>
                                </li>
                                <li class="locked">
                                    <span class="dashicons dashicons-lock"></span>
                                    <div><strong><?php esc_html_e( 'Live Capture', 'quick-cart-recovery' ); ?></strong><small><?php esc_html_e( 'Save email/phone before submit.', 'quick-cart-recovery' ); ?></small></div>
                                </li>
                                <li class="locked">
                                    <span class="dashicons dashicons-lock"></span>
                                    <div><strong><?php esc_html_e( 'Multi-Agent Support', 'quick-cart-recovery' ); ?></strong><small><?php esc_html_e( 'Assign chats to team members.', 'quick-cart-recovery' ); ?></small></div>
                                </li>
                                <li class="locked">
                                    <span class="dashicons dashicons-lock"></span>
                                    <div><strong><?php esc_html_e( 'Analytics Reports', 'quick-cart-recovery' ); ?></strong><small><?php esc_html_e( 'Graphical view of recovery.', 'quick-cart-recovery' ); ?></small></div>
                                </li>
                            </ul>
                            <div class="qcr-pro-footer">
                                <p><?php esc_html_e( 'Unlock these powerful features instantly!', 'quick-cart-recovery' ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }

        /**
         * Dashboard Tab
         */
        private function render_dashboard_tab() {
            $carts = $this->get_abandoned_orders();
            // Prefix updated
            $saved_msg = get_option( 'quick_cart_recovery_message', "Hi {name}, I saw you left items in the cart. Can I help?" );
            ?>
            <!-- Stats -->
            <div class="qcr-stats-grid">
                <div class="qcr-stat-box">
                    <span class="qcr-stat-label"><?php esc_html_e( 'Abandoned Carts', 'quick-cart-recovery' ); ?></span>
                    <h3 class="qcr-stat-value"><?php echo esc_html( count( $carts ) ); ?></h3>
                </div>
                <div class="qcr-stat-box">
                    <span class="qcr-stat-label"><?php esc_html_e( 'Potential Revenue', 'quick-cart-recovery' ); ?></span>
                    <!-- wp_kses_post used correctly here -->
                    <h3 class="qcr-stat-value"><?php echo wp_kses_post( $this->get_potential_revenue( $carts ) ); ?></h3>
                </div>
            </div>

            <!-- Table -->
            <div class="qcr-card">
                <div class="qcr-card-header">
                    <h2><?php esc_html_e( 'Recovery List', 'quick-cart-recovery' ); ?></h2>
                </div>
                <div class="qcr-table-wrap">
                    <table class="qcr-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Customer', 'quick-cart-recovery' ); ?></th>
                                <th><?php esc_html_e( 'Total', 'quick-cart-recovery' ); ?></th>
                                <th><?php esc_html_e( 'Date', 'quick-cart-recovery' ); ?></th>
                                <th><?php esc_html_e( 'Status', 'quick-cart-recovery' ); ?></th>
                                <th><?php esc_html_e( 'Action', 'quick-cart-recovery' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ( empty( $carts ) ) : ?>
                                <tr>
                                    <td colspan="5" class="qcr-no-data"><?php esc_html_e( 'No abandoned carts found.', 'quick-cart-recovery' ); ?></td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ( $carts as $order ) : 
                                    $phone = $order->get_billing_phone();
                                    $first_name = $order->get_billing_first_name();
                                    $last_name = $order->get_billing_last_name();
                                    $final_msg = str_replace( '{name}', $first_name, $saved_msg );
                                    $wa_url = "https://wa.me/" . preg_replace( '/[^0-9]/', '', $phone ) . "?text=" . urlencode( $final_msg );
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo esc_html( $first_name . ' ' . $last_name ); ?></strong><br>
                                        <span class="qcr-sub-text"><?php echo esc_html( $phone ? $phone : 'No phone' ); ?></span>
                                    </td>
                                    <td><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
                                    <td><?php echo esc_html( $order->get_date_created()->date( 'M j' ) ); ?></td>
                                    <td><span class="qcr-pill"><?php echo esc_html( $order->get_status() ); ?></span></td>
                                    <td>
                                        <?php if ( $phone ) : ?>
                                            <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" class="qcr-btn-action">
                                                <span class="dashicons dashicons-whatsapp"></span> <?php esc_html_e( 'Chat', 'quick-cart-recovery' ); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="qcr-disabled-text">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
        }

        /**
         * Settings Tab
         */
        private function render_settings_tab() {
            $default_msg = "Hi {name}, I noticed you left some items in your cart. Can I help you complete the order?";
            $saved_msg = get_option( 'quick_cart_recovery_message', $default_msg );
            ?>
            <div class="qcr-card">
                <div class="qcr-card-header">
                    <h2><?php esc_html_e( 'Message Settings', 'quick-cart-recovery' ); ?></h2>
                </div>
                <div class="qcr-card-body">
                    <form method="post" action="options.php">
                        <?php settings_fields( 'quick_cart_recovery_group' ); ?>
                        <?php do_settings_sections( 'quick_cart_recovery_group' ); ?>
                        
                        <div class="qcr-form-group">
                            <label><?php esc_html_e( 'WhatsApp Message Template', 'quick-cart-recovery' ); ?></label>
                            <textarea name="quick_cart_recovery_message" rows="6"><?php echo esc_textarea( $saved_msg ); ?></textarea>
                            <p class="description">
                                <?php esc_html_e( 'Available placeholder:', 'quick-cart-recovery' ); ?> <code>{name}</code>
                            </p>
                        </div>

                        <?php submit_button( __( 'Save Changes', 'quick-cart-recovery' ), 'primary qcr-btn-save' ); ?>
                    </form>
                </div>
            </div>
            <?php
        }

        /**
         * Helpers
         */
        private function get_abandoned_orders() {
            if ( ! class_exists( 'WooCommerce' ) ) return array();
            return wc_get_orders( array(
                'limit'   => 10,
                'status'  => array( 'pending', 'failed', 'cancelled' ),
                'orderby' => 'date',
                'order'   => 'DESC'
            ) );
        }

        private function get_potential_revenue( $orders ) {
            $total = 0;
            foreach ( $orders as $order ) {
                $total += $order->get_total();
            }
            return wc_price( $total );
        }
    }

    new Quick_Cart_Recovery();
}