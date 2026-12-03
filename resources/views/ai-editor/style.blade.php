@php($editorCss = \App\Support\VinnexEditor::publicCss())
@if($editorCss !== '')
<style id="vinnex-theme-stylesheet">{!! $editorCss !!}</style>
@endif
