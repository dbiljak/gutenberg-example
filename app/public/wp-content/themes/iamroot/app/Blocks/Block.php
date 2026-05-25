<?php

namespace App\Blocks;

use Illuminate\Support\Str;

abstract class Block {
    /**
     * Block name (auto-generated from class name)
     */
    protected string $name;

    /**
     * Block title (auto-generated from class name)
     */
    protected string $title;

    /**
     * Block description
     */
    protected string $description = '';

    /**
     * Block category
     */
    protected string $category = 'iar_blocks';

    /**
     * Block icon
     */
    protected string $icon = 'admin-generic';

    /**
     * Block keywords
     */
    protected array $keywords = [];

    /**
     * Block supports
     */
    protected array $supports = [
        'align'           => false,
        'anchor'          => true,
        'customClassName' => true,
        'jsx'             => true,
    ];

    /**
     * ACF fields for this block instance
     */
    protected array $fields = [];

    /**
     * Block example/preview data
     */
    protected array $example = [];

    public function __construct() {
        $this->name  = $this->generateBlockName();
        $this->title = $this->generateBlockTitle();

		$this->setupPreviewImage();
    }

    /**
     * Setup preview image if it exists
     */
    protected function setupPreviewImage(): void {
        $extensions = [ 'jpg', 'jpeg', 'png', 'webp' ];
        $base_path  = get_template_directory() . '/resources/images/block-preview/' . $this->name;
        $base_url   = get_template_directory_uri() . '/resources/images/block-preview/' . $this->name;

        foreach ( $extensions as $ext ) {
            $preview_path = $base_path . '.' . $ext;

            if ( file_exists( $preview_path ) ) {
                $this->example = [
                    'attributes' => [
                        'mode' => 'preview',
                        'data' => [
                            'preview_image' => $base_url . '.' . $ext,
                        ],
                    ],
                ];

                break;
            }
        }
    }

    /**
     * Register the ACF block
     */
    public function register(): void {
        if ( ! function_exists( 'acf_register_block_type' ) ) {
            return;
        }

        $args = [
            'name'            => 'iar-' . $this->name,
            'title'           => $this->title,
            'description'     => $this->description,
            'category'        => $this->category,
            'icon'            => $this->icon,
            'keywords'        => $this->keywords,
            'supports'        => $this->supports,
            'render_callback' => [ $this, 'render' ],
        ];

        if ( ! empty( $this->example ) ) {
            $args['example'] = $this->example;
        }

        acf_register_block_type( $args );
    }

    /**
     * Render the block
     */
    public function render( $block, $content = '', $is_preview = false, $post_id = 0 ): void {
        if ( $is_preview && ! empty( $block['data']['preview_image'] ) && empty( get_fields() ) ) {
            echo '<img src="' . esc_url( $block['data']['preview_image'] ) . '" />';

            return;
        }

        $view_name = 'blocks.' . $this->name;

        if ( ! \Roots\view()->exists( $view_name ) ) {
            if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                echo sprintf( '<div style="padding: 20px; background: #fee; border: 2px solid #c33;">
                        <strong>Block Error:</strong> View <code>%s</code> not found for block <code>%s</code>
                    </div>',

                    esc_html( $view_name ), esc_html( $this->name ) );
            }

            return;
        }

        $this->fields = get_fields() ?: [];

        $data = array_merge( $this->fields, [
                'block'      => $block,
                'content'    => $content,
                'is_preview' => $is_preview,
                'post_id'    => $post_id,
            ], $this->with( $block, $content, $is_preview, $post_id ) );

        try {
            echo \Roots\view( $view_name, $data )->render();
        } catch ( \Exception $e ) {
            if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                echo sprintf( '<div style="padding: 20px; background: #fee; border: 2px solid #c33;">
                        <strong>Block Render Error:</strong> %s
                    </div>', esc_html( $e->getMessage() ) );
            }
        }
    }

    /**
     * Additional data to pass to the view
     * Access fields via $this->fields['field_name']
     */
    protected function with( $block, $content = '', $is_preview = false, $post_id = 0 ): array {
        return [];
    }

    /**
     * Generate block name from class name
     * HomepageHeroBlock -> homepage-hero
     */
    protected function generateBlockName(): string {
        $name = class_basename( static::class );

        return Str::kebab( $name );
    }

    /**
     * Generate block title from class name
     * HomepageHeroBlock -> Homepage Hero
     */
    protected function generateBlockTitle(): string {
        $name = class_basename( static::class );

        return Str::headline( $name );
    }
}
