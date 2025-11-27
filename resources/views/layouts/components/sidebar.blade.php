<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" style="
    background: linear-gradient(to bottom, #A7D8FF, #E8F6FF);
    border-right: 2px solid #bde1ff;
    transition: .3s;
">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                <!-- Logo SVG tetap -->
                <svg width="25" viewBox="0 0 25 42" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <path d="M13.7918663,0.358365126 ..." id="path-1"></path>
                        <path d="M5.47320593,6.00457225 ..." id="path-3"></path>
                        <path d="M7.50063644,21.2294429 ..." id="path-4"></path>
                        <path d="M20.6,7.13333333 ..." id="path-5"></path>
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <use fill="#4AA3FF" xlink:href="#path-1"></use>
                    </g>
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2" style="color:#053a6d;">Dashboard</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow" style="background: transparent;"></div>

    <ul class="menu-inner py-1">

        <li class="menu-item active">
            <a href="{{ route('home') }}" class="menu-link" style="
                color:#054A91;
                background:#ffffff;
                font-weight:700;
                border-left: 5px solid #0a3d62;
                border-radius:0 8px 8px 0;
            ">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('pembelian.index')}}" class="menu-link" style="
                color:#054A91; font-weight:500; border-radius:8px; margin:4px 8px;
            " onmouseover="this.style.background='#fff';this.style.boxShadow='0 0 8px rgba(114,195,255,0.45)'"
              onmouseout="this.style.background='none';this.style.boxShadow='none'">
                <div>Pembelian</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('barang.index')}}" class="menu-link" style="
                color:#054A91; font-weight:500; border-radius:8px; margin:4px 8px;
            " onmouseover="this.style.background='#fff';this.style.boxShadow='0 0 8px rgba(114,195,255,0.45)'"
              onmouseout="this.style.background='none';this.style.boxShadow='none'">
                <div>Barang</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('suplier.index')}}" class="menu-link" style="
                color:#054A91; font-weight:500; border-radius:8px; margin:4px 8px;
            " onmouseover="this.style.background='#fff';this.style.boxShadow='0 0 8px rgba(114,195,255,0.45)'"
              onmouseout="this.style.background='none';this.style.boxShadow='none'">
                <div>Suplier</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('pesanan.index')}}" class="menu-link" style="
                color:#054A91; font-weight:500; border-radius:8px; margin:4px 8px;
            " onmouseover="this.style.background='#fff';this.style.boxShadow='0 0 8px rgba(114,195,255,0.45)'"
              onmouseout="this.style.background='none';this.style.boxShadow='none'">
                <div>Pesanan</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{route('pembeli.index')}}" class="menu-link" style="
                color:#054A91; font-weight:500; border-radius:8px; margin:4px 8px;
            " onmouseover="this.style.background='#fff';this.style.boxShadow='0 0 8px rgba(114,195,255,0.45)'"
              onmouseout="this.style.background='none';this.style.boxShadow='none'">
                <div>Pembeli</div>
            </a>
        </li>

    </ul>
</aside>
