<div class="bg-white py-8 lg:py-[80px]">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-center gap-8">
      @foreach( $awards as $award )
        @if( ! empty( $award['link'] ) )
          <a href="{{ $award['link'] }}" class="hover:opacity-80 transition-opacity" target="_blank" rel="noopener noreferrer">
            <img src="{{ $award['image'] }}" alt="{{ $award['alt'] ?? 'Award' }}" class="w-32 h-32 object-contain">
          </a>
        @else
          <img src="{{ $award['image'] }}" alt="{{ $award['alt'] ?? 'Award' }}" class="w-32 h-32 object-contain">
        @endif
      @endforeach
    </div>
  </div>
</div>
