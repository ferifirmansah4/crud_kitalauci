<ul id="sidebarnav">
    <li>
        <a href="{{ route('dashboard') }}" class="waves-effect">
            <i class="fa fa-chart-line m-r-10" aria-hidden="true"></i> Dashboard
        </a>
    </li>

    <li>
        <a href="{{ url('user') }}" class="waves-effect">
            <i class="fa fa-user-tie m-r-10" aria-hidden="true"></i> Kasir
        </a>
    </li>

    <li>
        <a href="{{ url('barang') }}" class="waves-effect">
            <i class="fa fa-box-open m-r-10" aria-hidden="true"></i> Barang
        </a>
    </li>

    <li>
        <a href="{{ url('pelanggan') }}" class="waves-effect">
            <i class="fa fa-users m-r-10" aria-hidden="true"></i> Data Pelanggan
        </a>
    </li>

    <li>
        <a href="{{ url('transaksi') }}" class="waves-effect">
            <i class="fa fa-shopping-bag m-r-10" aria-hidden="true"></i> Data Transaksi
        </a>
    </li>

    <li>
        <a href="{{ url('detail_transaksi') }}" class="waves-effect">
            <i class="fa fa-receipt m-r-10" aria-hidden="true"></i> Detail Transaksi
        </a>
    </li>

    <li>
        <a href="{{ url('login') }}" class="waves-effect">
            <i class="fa fa-sign-in-alt m-r-10" aria-hidden="true"></i> Login
        </a>
    </li>

    <li>
        <a href="#" class="waves-effect logout-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa fa-power-off m-r-10" aria-hidden="true"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>
</ul>
<style>
#sidebarnav {
    list-style: none;
    padding: 0;
    margin: 0;
}

#sidebarnav li {
    margin: 8px 0;
}

#sidebarnav a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    border-radius: 10px;
    color: #d1b3ff; /* 🌸 ungu muda lembut */
    font-weight: 500;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
}

#sidebarnav a i {
    width: 20px;
    text-align: center;
    font-size: 16px;
    color: #ce93d8; /* 💜 ikon ungu pastel */
    transition: color 0.3s ease;
}

#sidebarnav a:hover {
    background: linear-gradient(135deg, #ba68c8, #f48fb1);
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(240, 98, 146, 0.4);
    color: #fff; /* teks berubah jadi putih saat hover */
}

#sidebarnav a:hover i {
    color: #fff; /* ikon ikut berubah putih saat hover */
}

/* 🔴 Logout tetap beda biar menonjol */
#sidebarnav .logout-link {
    background: rgba(255, 0, 0, 0.15);
    color: #f8bbd0;
}

#sidebarnav .logout-link:hover {
    background: linear-gradient(135deg, #f06292, #d32f2f);
    color: #fff;
}


</style>

