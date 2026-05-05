<x-admin-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold mb-1">{{ __('Kullanıcı Yönetimi') }}</h1>
            <p class="text-text-muted font-medium">{{ __('Sistemdeki tüm kullanıcıları görüntüleyin ve yönetin.') }}</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('admin.users.index') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="İsim veya e-posta..." 
                       class="form-control pl-10 w-64">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Kullanıcı') }}</th>
                        <th>{{ __('Rol') }}</th>
                        <th>{{ __('E-posta') }}</th>
                        <th>{{ __('Kayıt Tarihi') }}</th>
                        <th>{{ __('Durum') }}</th>
                        <th class="text-right">{{ __('İşlemler') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 bg-primary-light rounded-full flex items-center justify-center font-bold text-primary">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-secondary uppercase text-[10px]">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="text-sm text-text-muted">
                                {{ $user->email }}
                            </td>
                            <td class="text-sm text-text-muted">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td>
                                @if($user->trashed())
                                    <span class="badge badge-danger">{{ __('Pasif') }}</span>
                                @else
                                    <span class="badge badge-success">{{ __('Aktif') }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary btn-sm" title="{{ __('Görüntüle') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @if($user->trashed())
                                        <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm text-success" title="{{ __('Aktif Et') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-secondary btn-sm text-danger" title="{{ __('Pasif Et') }}" onclick="return confirm('{{ __('Emin misiniz?') }}')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</x-admin-layout>
