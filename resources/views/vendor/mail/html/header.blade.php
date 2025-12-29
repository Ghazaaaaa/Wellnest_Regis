@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src={{asset('images/logo_hei_min.png')}} class="logo" alt="Hei Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
