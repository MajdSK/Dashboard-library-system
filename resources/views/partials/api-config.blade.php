{{-- ==========================================================================
     API CONFIGURATION  --  *** ASSIGN BEFORE RUNNING ***
     --------------------------------------------------------------------------
     Every network call in the dashboard goes through App.request('<key>')
     and reads its URL from this file. Nothing is hard-coded in the views.

     * An endpoint with url: '' is "not assigned yet". Calling it shows a
       warning toast and logs the key to the browser console instead of failing.
     * Paths may contain placeholders such as {id}; they are filled from the
       `params` option:  App.request('owner.books.update', {params:{id: 7}, ...})
     * Set `baseUrl` once (no trailing slash) and keep the paths relative.
     * Auth: requests send  Authorization: Bearer <token>  (token saved after
       sign-in) and the Laravel CSRF header. Change this in public/js/app.js
       (App.request) if the backend uses cookie sessions instead.

     Expected shapes are documented next to each endpoint. List endpoints may
     return  [ ... ]  or  { data: [ ... ] }.
     ========================================================================== --}}
<script>
  window.APP_CONFIG = {
    // TODO: API base URL, e.g. 'https://api.example.com/api/v1'
    baseUrl: '',

    // TODO: set to true once sign-in works. While false, every dashboard page
    // can be opened directly (useful for previewing the UI without a backend).
    requireAuth: false,

    endpoints: {

      /* ---------------- Authentication ---------------- */
      auth: {
        // body: { phone, password }
        // response: { token, role: 'admin' | 'owner' | 'user', user: { name } }
        login:  { method: 'POST', url: '' },   // TODO assign
        logout: { method: 'POST', url: '' },   // TODO assign
      },

      /* ---------------- Shared (all roles) ---------------- */
      categories: {
        // response: [ { id, name } ]
        list: { method: 'GET', url: '' },      // TODO assign
      },
      books: {
        // query: { q, category }   response: [ { id, name, category, author, quantity, price, description, cover_url?, is_favorite? } ]
        search: { method: 'GET', url: '' },    // TODO assign
        // path: {id}               response: one book object
        show:   { method: 'GET', url: '' },    // TODO assign  e.g. '/books/{id}'
      },
      notifications: {
        // response: [ { id, title, body, read, created_at } ]
        // Backend creates: "days left to return" for borrowers, "new order request" for owners.
        list: { method: 'GET', url: '' },      // TODO assign
      },

      /* ---------------- Borrower (User) ---------------- */
      user: {
        orders: {
          // response: [ { id, status, payment_status, created_at, items: [ { book_name, return_date } ] } ]
          list:         { method: 'GET',   url: '' },   // TODO assign
          // body: { items: [ { book_id, return_date } ], location: { address, lat, lng },
          //         payment: { method, details } }   (needs server approval)
          create:       { method: 'POST',  url: '' },   // TODO assign
          // path: {id}   body: { status: 'preparing' | 'sent' | 'received' }
          updateStatus: { method: 'PATCH', url: '' },   // TODO assign  e.g. '/user/orders/{id}/status'
        },
        favorites: {
          // response: same book objects as books.search
          list:   { method: 'GET',    url: '' },   // TODO assign
          // body: { book_id }
          add:    { method: 'POST',   url: '' },   // TODO assign
          // path: {id} = book id
          remove: { method: 'DELETE', url: '' },   // TODO assign  e.g. '/user/favorites/{id}'
        },
        // query: { from, to }
        // response: { borrowed: [ { label, value } ], orders: [ { label, value } ] }
        reports: { method: 'GET', url: '' },        // TODO assign
      },

      /* ---------------- Library owner (Owner) ---------------- */
      owner: {
        // response: { total_books, pending_orders, active_loans, unpaid_orders }
        stats: { method: 'GET', url: '' },          // TODO assign
        books: {
          // body: { name, category, author, quantity, price, description }
          create: { method: 'POST', url: '' },      // TODO assign
          // path: {id}   body: same as create
          update: { method: 'PUT',  url: '' },      // TODO assign  e.g. '/owner/books/{id}'
        },
        orders: {
          // query: { status }
          // response: [ { id, user: { name, phone }, location, payment_info, status, payment_status, created_at,
          //               items: [ { book_name, return_date } ] } ]
          list:          { method: 'GET',   url: '' },   // TODO assign
          // path: {id}   body: { status }
          // NOTE: when status becomes 'sent' the BACKEND must reduce each book's quantity automatically.
          updateStatus:  { method: 'PATCH', url: '' },   // TODO assign
          // path: {id}   body: { payment_status: 'unpaid' | 'paid' }
          updatePayment: { method: 'PATCH', url: '' },   // TODO assign
        },
        // query: { from, to }   response: { borrowed: [ { label, value } ], orders: [ { label, value } ] }
        reports: { method: 'GET', url: '' },        // TODO assign
      },

      /* ---------------- Platform admin (Admin) ---------------- */
      admin: {
        // response: { users, owners, books, orders }
        stats: { method: 'GET', url: '' },          // TODO assign
        users: {
          // query: { q }   response: [ { id, name, phone, active, created_at } ]
          list:   { method: 'GET',   url: '' },     // TODO assign
          // path: {id}   body: { active: true | false }
          toggle: { method: 'PATCH', url: '' },     // TODO assign
        },
        owners: {
          // query: { q }   response: [ { id, name, phone, library_name, books_count, active } ]
          list:   { method: 'GET',   url: '' },     // TODO assign
          toggle: { method: 'PATCH', url: '' },     // TODO assign
        },
        orders: {
          // query: { status }   same shape as owner.orders.list
          list: { method: 'GET', url: '' },         // TODO assign
        },
        // query: { from, to }   response: { borrowed: [ { label, value } ], orders: [ { label, value } ] }
        reports: { method: 'GET', url: '' },        // TODO assign
      },
    },
  };

  // Named web routes, so scripts never hard-code URLs.
  window.APP_ROUTES = {
    login:     @json(route('login')),
    userBook:  @json(route('user.books.show', ['id' => '__ID__'])),
    userOrders:@json(route('user.orders')),
    dashboards: {
      admin: @json(route('admin.dashboard')),
      owner: @json(route('owner.dashboard')),
      user:  @json(route('user.dashboard')),
    },
  };
</script>
