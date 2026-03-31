@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" class="d-inline-block">
@if (trim($slot) === 'Laravel')
    @if(file_exists('public/storage/logo/'.get_frontend_settings('dark_logo')))
        <img src="{{asset('storage/logo/'.get_frontend_settings('dark_logo'))}}" class="logo" alt="....">
    @else
        <img src="{{asset('storage/image/logo.png')}}" class="logo" alt="">
    @endif
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
