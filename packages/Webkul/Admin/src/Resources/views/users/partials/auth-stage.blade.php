{{-- Elephant mascot (idle loop / success / fail), clips in public/media/elephpant2 cut from elephpant2.mp4. --}}
<div
    class="adm-stage"
    data-adm-mascot
    aria-hidden="true"
    v-pre
>
    <video
        class="clip-reposo"
        poster="{{ asset('media/elephpant2/reposo.webp') }}"
        muted
        loop
        playsinline
        preload="auto"
    >
        <source src="{{ asset('media/elephpant2/reposo.webm') }}" type="video/webm">
        <source src="{{ asset('media/elephpant2/reposo.mp4') }}" type="video/mp4">
    </video>

    <video class="clip-exito" muted playsinline preload="auto">
        <source src="{{ asset('media/elephpant2/exito.webm') }}" type="video/webm">
        <source src="{{ asset('media/elephpant2/exito.mp4') }}" type="video/mp4">
    </video>

    <video class="clip-fallo" muted playsinline preload="auto">
        <source src="{{ asset('media/elephpant2/fallo.webm') }}" type="video/webm">
        <source src="{{ asset('media/elephpant2/fallo.mp4') }}" type="video/mp4">
    </video>
</div>
