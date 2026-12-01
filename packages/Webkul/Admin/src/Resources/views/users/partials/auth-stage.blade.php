{{-- Elephant mascot (idle loop / success / fail), clips in public/media/elephpant2 cut from elephpant2.mp4.  The login passes clips=kart (public/media/kart, cut from kart.mp4). --}}
@php($clips = $clips ?? 'elephpant2')
<div
    class="adm-stage adm-stage--{{ $clips }}"
    data-adm-mascot
    aria-hidden="true"
    v-pre
>
    <video
        class="clip-reposo"
        poster="{{ asset('media/'.$clips.'/reposo.webp') }}"
        muted
        loop
        playsinline
        preload="auto"
    >
        <source src="{{ asset('media/'.$clips.'/reposo.webm') }}" type="video/webm">
        <source src="{{ asset('media/'.$clips.'/reposo.mp4') }}" type="video/mp4">
    </video>

    <video class="clip-exito" muted playsinline preload="auto">
        <source src="{{ asset('media/'.$clips.'/exito.webm') }}" type="video/webm">
        <source src="{{ asset('media/'.$clips.'/exito.mp4') }}" type="video/mp4">
    </video>

    <video class="clip-fallo" muted playsinline preload="auto">
        <source src="{{ asset('media/'.$clips.'/fallo.webm') }}" type="video/webm">
        <source src="{{ asset('media/'.$clips.'/fallo.mp4') }}" type="video/mp4">
    </video>
</div>
