@extends('layouts.master')
@section('content')

<div class="dashboard-ecommerce">
  <div class="container-fluid dashboard-content ">
    <div class="row">
      <div class="col-12">
        <div class="page-header">
          <h2 class="pageheader-title">Tabel Penjualan</h2>
        </div>
      </div>
    </div>

    <div class="ecommerce-widget">
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <h5 class="card-header">Tambah Penjualan <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-primary">Kembali</a></h5>
            <div class="card-body p-3">
              <form action="{{ route('penjualan.store') }}" method="post" id="form-penjualan">
                @csrf

                <!-- ===== header: kasir, member, tanggal ===== -->
                <div class="row mb-3">
                  <div class="col-md-3">
                    <label for="id_kasir" class="form-label">Nama Kasir</label>
                    <select name="id_kasir" id="id_kasir" class="form-control">
                      <option value="">Pilih Kasir</option>
                      @foreach ($user as $k)
                        <option value="{{ $k->id_kasir }}" {{ old('id_kasir') == $k->id_kasir ? 'selected' : '' }}>
                          {{ $k->nama_kasir }}
                        </option>
                      @endforeach
                    </select>
                    @error('id_kasir')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3">
                    <label for="id_member" class="form-label">Nama Member</label>
                    <select name="id_member" id="id_member" class="form-control">
                      <option value="">Pilih member</option>
                      @foreach ($member as $m)
                        <option value="{{ $m->id_member }}" data-member="{{ $m->member }}" {{ old('id_member') == $m->id_member ? 'selected' : '' }}>
                          {{ $m->nama }}
                        </option>
                      @endforeach
                    </select>
                    @error('id_member')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3">
                    <label for="diskon" class="form-label">Diskon</label>
                    <input type="number" class="form-control" name="diskon" placeholder="diskon 1-100">
                  </div>

                  <div class="col-md-3">
                    <label for="tgl" class="form-label">Tanggal Transaksi</label>
                    <input type="date" class="form-control" name="tgl" id="tgl" value="{{ old('tgl', date('Y-m-d')) }}" required>
                    @error('tgl')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                  </div>
                </div>

                <!-- ===== product cards (loop barangList di sini) ===== -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3" id="productsRow">
  @foreach($barang as $br)
  <div class="col">
    <div class="product-thumbnail p-2 d-flex flex-column h-100">
      <div class="product-img-head">
        <div class="product-img">
          <img src="{{ asset('storage/'.$br->photo) }}" 
               alt="" width="300">
        </div>
      </div>

      <div class="product-content d-flex flex-column mt-2 ">
        <h3 class="harga-produk mb-1" style="margin: 0; font-size: 18px; font-weight:600;">
          Rp {{ number_format($br->harga_barang,0,',','.') }}
        </h3>

        <h6 class="product-title mb-2" style="margin:0;">
          {{ $br->nama_barang }}
        </h6>

        <div class="mt-auto">
          <div class="d-flex align-items-center">
            <input type="number" min="1" value="1" class="form-control form-control-sm qty-input me-2" style="width:80px;">
            <button type="button" class="btn btn-primary btn-add-to-cart"
                    data-kd="{{ $br->kd_barang }}"
                    data-name="{{ $br->nama_barang }}"
                    data-price="{{ $br->harga_barang }}">Add</button>
          </div>
        </div>
        
      </div>
    </div>
  </div>
  @endforeach
</div>

                <!-- ===== CART PANEL ===== -->
                <div class="card mt-3">
                  <div class="card-header">Cart</div>
                  <div class="card-body">
                    <div class="table-responsive mb-3">
                      <table class="table table-sm" id="cartTable">
                        <thead>
                          <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                        </thead>
                        <tbody></tbody>
                      </table>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                          <strong>Total:</strong>
                          <strong id="cartTotal">0</strong>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <label>Diskon (5%)</label>
                        <input type="text" id="cartDiskon" class="form-control" readonly>
                      </div>
                      
                      <div class="col-md-4">
                        <label>Total Akhir</label>
                        <input type="text" id="cartTotalAkhir" class="form-control" readonly>
                      </div>

                      <div class="col-md-4">
                        <label>Bayar</label>
                        <input type="number" min="0" class="form-control" id="cartBayar" name="bayar" required>
                        @error('bayar')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                      </div>
                      <div class="col-md-4">
                        <label>Kembalian</label>
                        <input type="text" id="cartKembalian" class="form-control" readonly>
                      </div>
                    </div>

                    <input type="hidden" name="items_json" id="items_json">
                    <div class="text-end">
                      <button type="submit" class="btn btn-success" id="btnSubmit">Simpan Transaksi</button>
                    </div>
                  </div>
                </div>
                <!-- end cart-->

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div >

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function(){

  let currentTotal = 0;
  let currentDiskon = 0;
  let currentTotalAkhir = 0;
  let currentDiskonPct = 0;

  const cart = {}; // key = kd_barang

  function formatRp(n){
    return new Intl.NumberFormat('id-ID', {minimumFractionDigits:0}).format(n);
  }

  function hitungDiskon(total){
    // ambil input diskon persen dari form
    const diskInput = document.querySelector('input[name="diskon"]');
    let userPct = 0;
    if (diskInput) userPct = Number(diskInput.value || 0);

    if (userPct < 0) userPct = 0;
    if (userPct > 100) userPct = 100;

    // cek member
    const sel = document.getElementById('id_member');
    let isMember = false;
    if (sel) {
      const opt = sel.options[sel.selectedIndex];
      isMember = !!(opt && opt.dataset && opt.dataset.member && opt.dataset.member.toLowerCase() === 'yes');
    }

    // hitung effective percent
    let effective = userPct;
    if (isMember) {
      if (userPct < 95) effective = Math.min(100, userPct + 5);
      else effective = userPct;
    }

    currentDiskonPct = effective;
    const amount = Math.round(total * (effective / 100));
    return amount;
  }

  function renderCart(){
    const tbody = document.querySelector('#cartTable tbody');
    tbody.innerHTML = '';
    let total = 0;
    Object.values(cart).forEach(item => {
      const subtotal = item.price * item.qty;
      total += subtotal;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${item.name}</td>
        <td>${formatRp(item.price)}</td>
        <td><input type="number" min="1" value="${item.qty}" data-kd="${item.kd}" class="form-control form-control-sm cart-qty" style="width:80px;"></td>
        <td>${formatRp(subtotal)}</td>
        <td><button type="button" class="btn btn-sm btn-danger btn-remove" data-kd="${item.kd}">x</button></td>
      `;
      tbody.appendChild(tr);
    });

    currentTotal = Math.round(total);
    currentDiskon = Math.round(hitungDiskon(currentTotal));
    currentTotalAkhir = currentTotal - currentDiskon;

    document.getElementById('cartTotal').textContent = formatRp(currentTotal);
    document.getElementById('cartDiskon').value = formatRp(currentDiskon) + ' (' + currentDiskonPct + '%)';
    document.getElementById('cartTotalAkhir').value = formatRp(currentTotalAkhir);

    document.getElementById('items_json').value = JSON.stringify(Object.values(cart).map(i => ({
      kd: i.kd, name: i.name, price: i.price, qty: i.qty
    })));

    recalcKembalian();
  }

  function recalcKembalian(){
    const bayar = Number(document.getElementById('cartBayar').value || 0);
    const kembalian = bayar - currentTotalAkhir;
    document.getElementById('cartKembalian').value = formatRp(kembalian < 0 ? 0 : kembalian);
  }

  // add to cart
  document.querySelectorAll('.btn-add-to-cart').forEach(btn=>{
    btn.addEventListener('click', function(){
      const kd = this.dataset.kd;
      const name = this.dataset.name;
      const price = Number(this.dataset.price || 0);
      const parent = this.closest('.product-thumbnail');
      const qtyInput = parent.querySelector('.qty-input');
      let qty = Number(qtyInput ? qtyInput.value : 1);
      if (!qty || qty < 1) qty = 1;

      if (cart[kd]) cart[kd].qty += qty;
      else cart[kd] = { kd, name, price, qty };

      renderCart();
    });
  });

  // qty change & remove
  document.getElementById('cartTable').addEventListener('input', function(e){
    if (e.target.classList.contains('cart-qty')) {
      const kd = e.target.dataset.kd;
      let q = parseInt(e.target.value) || 1;
      if (q < 1) q = 1;
      if (cart[kd]) { cart[kd].qty = q; renderCart(); }
    }
  });

  document.getElementById('cartTable').addEventListener('click', function(e){
    if (e.target.classList.contains('btn-remove')) {
      const kd = e.target.dataset.kd;
      delete cart[kd];
      renderCart();
    }
  });

  // recalc kembalian saat input bayar berubah
  document.getElementById('cartBayar').addEventListener('input', recalcKembalian);

  // ketika member berubah -> recalc
  document.getElementById('id_member').addEventListener('change', function(){
    renderCart();
  });

  // NEW: ketika diskon input berubah -> recalc (fix masalahmu)
  const diskInputElm = document.querySelector('input[name="diskon"]');
  if (diskInputElm) {
    diskInputElm.setAttribute('min', 0);
    diskInputElm.setAttribute('max', 100);
    diskInputElm.value = diskInputElm.value || 0;
    diskInputElm.addEventListener('input', function(){
      // clamp
      let v = Number(this.value || 0);
      if (v < 0) v = 0;
      if (v > 100) v = 100;
      this.value = v;
      renderCart();
    });
  }

  // submit guard
  document.getElementById('form-penjualan').addEventListener('submit', function(e){
    const items = Object.values(cart);
    if (items.length === 0) {
      e.preventDefault();
      showError('Cart kosong. Tambahkan minimal 1 item.');
      return;
    }
    const bayar = Number(document.getElementById('cartBayar').value || 0);
    if (bayar < currentTotalAkhir) {
      e.preventDefault();
      showError('Jumlah pembayaran tidak cukup untuk total akhir.');
      return;
    }
    // items_json sudah terisi
  });

  // initial render
  renderCart();

});
</script>
@endsection
