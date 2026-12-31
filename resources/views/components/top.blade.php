<header class="dash_header">
    <div class="heleft">
        <span class="toggle_side only_mobile">
            <i class="fa-solid fa-angle-left"></i>
        </span>

        <form action="" method="get" class="global_form">
            <input type="text" name="global" id="global" placeholder="Cari apapun.." required autocomplete="off" />
            <button type="submit" class="glob_submit">
                <i class="fa-brands fa-sistrix"></i>
            </button>
        </form>
    </div>
    <div class="heright">
        <div class="box_profile">
            @php
                $img = null;
                if( auth()->check()){
                    $avatarMeta = auth()->user()->avatar;
                    $img = $avatarMeta ? $avatarMeta : asset('images/user.png');
                } else {
                    $img = asset('images/user.png');
                }
            @endphp
            <div class="box_flex">
                <div class="item_flexcoulm">
                    <span class="text_username">{{ auth()->user()->name }}</span>
                </div>
                <img src="{{ $img }}" alt="{{ auth()->user()->name }}" class="profile_user">
            </div>
            <div class="profile_absolute">
                <a href="" class="profile_link">Profile</a>
                @can('isAdmin')
                    <a href="" class="profile_link">Lisensi</a>
                    <a href="" class="profile_link">Plugin</a>
                @endcan

                @can('isMember')
                    <a href="" class="profile_link">My Lisensi</a>
                    <a href="" class="profile_link">Download Plugin</a>
                    <a href="" class="profile_link">Dokumentasi</a>
                @endcan
                <form action="{{ route('user.logout') }}" method="post" class="logout_form">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>
<div class="spacer_header"></div>