<?php

namespace App\Blocks;

use App\Traits\ImageTrait;

class Awards extends Block {
    use ImageTrait;

    protected string $icon = 'awards';
    protected string $description = 'Awards section with logos and links';

    /**
     * Process data before passing to view
     * Access ACF fields via $this->fields['field_name']
     */
    protected function with( $block, $content = '', $is_preview = false, $post_id = 0 ): array {
        return [
            'awards' => $this->getAwards(),
        ];
    }

    private function getAwards(): array {
        $awards = $this->fields['awards'] ?? [];
        $data   = [];

        if ( empty( $awards ) ) {
            return [];
        }

        foreach ( $awards as $award ) {
            $data[] = [
                'image'  => $this->tGetImageUrl( $award['image'] ),
                'link'   => ! empty( $award['link'] ) ? esc_url( $award['link']['url'] ) : '',
                'target' => ! empty( $award['link'] ) ? $award['link']['target'] : '',
            ];
        }

        return $data;
    }
}
