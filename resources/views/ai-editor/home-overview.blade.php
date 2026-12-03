@php
    $overviewKeys = ['home_overview_label', 'home_overview_body_1', 'home_overview_body_2'];
    $overview = array_map([\App\Support\VinnexEditor::class, 'text'], $overviewKeys);
@endphp
<div class="container bg-grey rounded" data-vinnex-hide-empty @if(!array_filter($overview, static fn ($text) => $text !== '')) hidden @endif>
   <div class="row">
      <div class="col-md-12 p-5">
      @foreach($overviewKeys as $index => $key)
          <span data-vinnex-copy="{{ $key }}">{{ $overview[$index] }}</span>
      @endforeach
      </div>
   </div>
</div>
