<style>
    .custom-btn {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 500;
            color: black;
            background: white;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
            justify-content: flex-start;
        }
        .custom-btn.tonal {
            background: rgba(248, 124, 23, 0.2);
            color: rgba(248, 124, 23, 1);
        }
        .custom-btn .icon {
            margin-right: 8px;
        }

        .custom-btn.active {
            background: rgba(248, 124, 23, 0.2);
            color: rgba(248, 124, 23, 1);
        }

</style>

@php
    $currentRoute = Route::currentRouteName();
@endphp

<div id="sidebar" class="vh-100 p-2" style="border-right: 1px solid gainsboro; background-color: white;">
    <ul class="nav flex-column mt-2">
        <li class="nav-item mb-2">
            <button class="custom-btn @if($currentRoute == 'admin.hospital.index') active @endif" onmouseover="this.classList.add('tonal')" 
                    onmouseleave="this.classList.remove('tonal')" 
                    onclick="window.location.href='<?= route('admin.hospital.index'); ?>'">
                <div class="icon"><i class="bi bi-house-door"></i></div>
                <span class="text-button">Rumah Sakit</span>
            </button>
        </li>
        <li class="nav-item mb-2">
            <button class="custom-btn @if($currentRoute == 'admin.patient.index') active @endif" onmouseover="this.classList.add('tonal')" 
                    onmouseleave="this.classList.remove('tonal')" 
                    onclick="window.location.href='<?= route('admin.patient.index'); ?>'">
                <div class="icon"><i class="bi bi-people"></i></div>
                <span class="text-button">Pasien</span>
            </button>
        </li>
        
        <li class="nav-item mb-2">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="custom-btn" onmouseover="this.classList.add('tonal')" 
                        onmouseleave="this.classList.remove('tonal')" 
                        type="submit">
                    <div class="icon"><i class="bi bi-box-arrow-left"></i></div>
                    <span class="text-button">Logout</span>
                </button>
            </form>
        </li>
    </ul>
</div>
