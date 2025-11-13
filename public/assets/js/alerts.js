// alerts.js (Toast style)
function showSuccess(message = 'Berhasil!') {
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end', // kanan atas
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.onmouseenter = Swal.stopTimer
      toast.onmouseleave = Swal.resumeTimer
    }
  });
  
  Toast.fire({
    icon: 'success',
    title: message
  });
}

function showError(message = 'Terjadi kesalahan!') {
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end', // kanan atas
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.onmouseenter = Swal.stopTimer
      toast.onmouseleave = Swal.resumeTimer
    }
  });

  Toast.fire({
    icon: 'error',
    title: message
  });
}

function initConfirmDelete(selector = '.btn-delete') {
  document.querySelectorAll(selector).forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      let nama = this.getAttribute('data-nama') || 'item ini';
      let href = this.getAttribute('href');
      let form = this.closest('form');

      Swal.fire({
        title: 'Yakin?',
        text: "Data " + nama + " akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          if (form) {
            form.submit();
          } else if (href) {
            window.location.href = href;
          }
        }
      });
    });
  });
}

document.addEventListener('DOMContentLoaded', function() {
  initConfirmDelete();
});
