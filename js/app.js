$(document).ready(function () {

  // ─── Watchlist toggle — adds/removes listing without page reload ───────────
  $(document).on('click', '.watchlist-btn', function () {
    const btn       = $(this);
    const listingId = btn.data('id');
    const isWatched = btn.hasClass('active');

    $.ajax({
      url:      'ajax/watchlist.php',
      method:   'POST',
      data:     { listing_id: listingId, action: isWatched ? 'remove' : 'add' },
      dataType: 'json',
      success: function (res) {
        if (res.success) {
          btn.toggleClass('active');
          btn.attr('title', isWatched ? 'Add to Watchlist' : 'Remove from Watchlist');
          showToast(res.message, 'success');
        } else {
          showToast(res.message || 'Please log in first.', 'warning');
        }
      },
      error: function () {
        showToast('An error occurred. Please try again.', 'danger');
      }
    });
  });

  // ─── Image upload preview (create listing form) ───────────────────────────
  $('#listing-images').on('change', function () {
    const preview = $('#image-preview').empty();
    const files   = Array.from(this.files).slice(0, 8);
    files.forEach(function (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        preview.append(
          $('<img>').attr('src', e.target.result)
                   .addClass('img-thumbnail me-2 mb-2')
                   .css({ width: 100, height: 100, objectFit: 'cover' })
        );
      };
      reader.readAsDataURL(file);
    });
  });

  // ─── Admin: confirm delete action ────────────────────────────────────────
  $(document).on('click', '.btn-delete', function (e) {
    e.preventDefault();
    const target = $(this).data('target'); // 'user' or 'listing'
    const id     = $(this).data('id');

    if (!confirm(`Are you sure you want to delete this ${target}? This cannot be undone.`)) {
      return;
    }
    $.post('ajax/delete.php', { type: target, id: id }, function (res) {
      if (res.success) {
        $(`#row-${id}`).fadeOut(300, function () { $(this).remove(); });
      } else {
        alert(res.message || 'Delete failed.');
      }
    }, 'json');
  });

  // ─── Toast notification helper ────────────────────────────────────────────
  function showToast(message, type) {
    const toast = $('<div>').addClass(`alert alert-${type} toast-msg`)
                            .text(message).appendTo('body');
    setTimeout(() => toast.fadeOut(400, function () { $(this).remove(); }), 3000);
  }

});
