{{-- USER > Favourite books. API: user.favorites.list, user.favorites.remove --}}
@extends('layouts.app', ['role' => 'user'])
@section('title_key', 'nav.favorites')

@section('content')
<div class="page-header"><div><h2 data-i18n="nav.favorites"></h2><p data-i18n="user.favoritesSub"></p></div></div>
<div class="book-grid" id="favGrid"></div>
@endsection

@push('scripts')
<script>
  (function () {
    var books = [];
    var grid = document.getElementById('favGrid');

    function render() {
      if (!books.length) {
        grid.innerHTML = '<div class="empty" style="grid-column:1/-1"><span class="material-symbols-outlined">favorite</span>' + App.esc(App.t('user.noFavorites')) + '</div>';
        return;
      }
      grid.innerHTML = books.map(function (b) { b.is_favorite = true; return App.bookCard(b); }).join('');
      App.translateDom(grid);
    }

    // API: user.favorites.list
    App.request('user.favorites.list').then(function (res) { books = App.rows(res); render(); });

    grid.addEventListener('click', function (e) {
      var f = e.target.closest('[data-fav]'); if (!f) return;
      var id = f.getAttribute('data-fav');
      // API: user.favorites.remove (path {id} = book id)
      App.request('user.favorites.remove', { params: { id: id } }).then(function (res) {
        if (res) { books = books.filter(function (b) { return String(b.id) !== String(id); }); render(); }
      });
    });

    document.addEventListener('app:langchange', render);
    render();
  })();
</script>
@endpush
