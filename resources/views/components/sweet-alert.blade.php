<div x-data="{ openCrear: false }" x-show="open"
    @sweet-alert.window="
     {{-- Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.onmouseenter = Swal.stopTimer;
          toast.onmouseleave = Swal.resumeTimer;
        }
      }).fire({
        icon: event.detail.icon,
        title: event.detail.title
      }); --}}

      Swal.fire({
        title: event.detail.title,
        text: event.detail.text,
        icon: event.detail.icon
      });
    ">
</div>
