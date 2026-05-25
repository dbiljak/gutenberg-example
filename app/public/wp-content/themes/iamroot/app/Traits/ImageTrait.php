<?php

namespace App\Traits;

trait ImageTrait {
    public function tGetImageUrl( int $id, string $size = 'full' ): string {
        $image = wp_get_attachment_image_src( $id, $size );

        if ( empty( $image ) ) {
            return '';
        }

        return esc_url( $image[0] );
    }
}
