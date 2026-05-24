@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'data-management.html')
@section('search-placeholder', 'Search files, categories...')

@section('content')
    @php
        $classificationColors = [
            'confidential' => 'bg-purple-50 text-purple-600',
            'personal' => 'bg-emerald-50 text-emerald-600',
            'work' => 'bg-blue-50 text-blue-600',
        ];
    @endphp

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">File Vault Management</h3>
            <p class="text-slate-500 mt-1">Manage, encrypt, and organize your sensitive data records.</p>
        </div>
        <div class="flex space-x-3">
            <button type="button" onclick="document.getElementById('bulkUploadInput').click();" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center">
                <i class="fas fa-file-import mr-2 text-indigo-500"></i> Bulk Upload
            </button>
            <button type="button" onclick="openModal('addModal')" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-indigo-500/20 transition-all flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i> Add New Record
            </button>
        </div>
    </div>

    <form id="bulkUploadForm" method="POST" action="{{ route('vault.bulk-upload') }}" enctype="multipart/form-data" class="hidden">
        @csrf
        <input id="bulkUploadInput" type="file" name="files[]" multiple onchange="document.getElementById('bulkUploadForm').submit();">
    </form>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="data-management.html" class="flex items-center space-x-4">
                <select name="classification" class="bg-slate-50 border-none outline-none text-xs font-bold text-slate-500 px-4 py-2 rounded-xl focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Categories</option>
                    <option value="confidential" @selected(request('classification') === 'confidential')>Confidential</option>
                    <option value="personal" @selected(request('classification') === 'personal')>Personal</option>
                    <option value="work" @selected(request('classification') === 'work')>Work</option>
                </select>
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                <button type="submit" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                    <i class="fas fa-filter"></i>
                </button>
            </form>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                @if($records->total() > 0)
                    Showing {{ $records->firstItem() }}-{{ $records->lastItem() }} of {{ $records->total() }} records
                @else
                    Showing 0 records
                @endif
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-bold tracking-widest">
                        <th class="py-4 px-8">File Name / Label</th>
                        <th class="py-4 px-8">Owner Reference</th>
                        <th class="py-4 px-8">Classification</th>
                        <th class="py-4 px-8">Encryption Status</th>
                        <th class="py-4 px-8 text-center">Last Modified</th>
                        <th class="py-4 px-8 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($records as $record)
                        @php
                            $classification = $record->classification ?? 'confidential';
                            $classificationLabel = ucfirst($classification);
                            $classificationClass = $classificationColors[$classification] ?? 'bg-slate-100 text-slate-600';
                            $locked = (bool) $record->is_locked;
                            $statusClass = $locked ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600';
                            $statusIcon = $locked ? 'fa-lock' : 'fa-unlock';
                            $statusLabel = $locked ? 'Locked' : 'Unlocked';
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors" data-record-id="{{ $record->id }}">
                            <td class="py-5 px-8 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-indigo-50 p-2.5 rounded-xl">
                                        <i class="fas fa-folder text-indigo-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">{{ $record->label }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-8">
                                <p class="text-sm font-medium text-slate-600">{{ $record->owner?->email }}</p>
                            </td>
                            <td class="py-5 px-8">
                                <span class="{{ $classificationClass }} px-3 py-1 rounded-lg text-[10px] font-bold uppercase">{{ $classificationLabel }}</span>
                            </td>
                            <td class="py-5 px-8">
                                <span class="{{ $statusClass }} px-3 py-1 rounded-lg text-[10px] font-bold uppercase flex items-center w-fit">
                                    <i class="fas {{ $statusIcon }} mr-1.5 text-[8px]"></i> {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-center text-xs font-medium text-slate-400">{{ $record->updated_at->format('Y-m-d') }}</td>
                            <td class="py-5 px-8 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <button type="button"
                                            class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all duration-200"
                                            onclick="openVaultViewModal(this)"
                                            data-id="{{ $record->id }}"
                                            data-label="{{ e($record->label) }}"
                                            data-classification="{{ $classification }}"
                                            data-locked="{{ $locked ? '1' : '0' }}"
                                            data-created="{{ $record->created_at->format('Y-m-d') }}"
                                            data-hash="{{ $record->metadata_hash }}"
                                            data-owner-email="{{ e($record->owner?->email ?? '') }}">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    <button type="button"
                                            class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-amber-500 hover:text-white transition-all duration-200"
                                            onclick="openVaultEditModal(this)"
                                            data-id="{{ $record->id }}"
                                            data-label="{{ e($record->label) }}"
                                            data-classification="{{ $classification }}"
                                            data-locked="{{ $locked ? '1' : '0' }}"
                                            data-owner-email="{{ e($record->owner?->email ?? '') }}">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button type="button"
                                            class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white transition-all duration-200"
                                            onclick="openVaultDeleteModal(this)"
                                            data-id="{{ $record->id }}"
                                            data-label="{{ e($record->label) }}">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-8 text-center text-sm font-medium text-slate-400">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                @php
                    $current = $records->currentPage();
                    $last = $records->lastPage();
                    $pages = collect([$current - 1, $current, $current + 1])->filter(fn($p) => $p >= 1 && $p <= $last)->unique()->values();
                @endphp
                <a href="{{ $records->previousPageUrl() ?? '#' }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 transition-colors {{ $records->onFirstPage() ? 'pointer-events-none opacity-50' : '' }}">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
                @foreach($pages as $page)
                    <a href="{{ $records->url($page) }}" class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-xs {{ $page === $current ? 'bg-indigo-600 text-white font-bold text-xs shadow-lg shadow-indigo-600/20' : 'bg-white border border-slate-200 text-slate-600 font-bold text-xs hover:border-indigo-600 hover:text-indigo-600 transition-all' }}">
                        {{ $page }}
                    </a>
                @endforeach
                <a href="{{ $records->nextPageUrl() ?? '#' }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 transition-colors {{ $current >= $last ? 'pointer-events-none opacity-50' : '' }}">
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
            </div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Page {{ $current }} of {{ $last }}</p>
        </div>
    </div>

    <div id="addModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 transform transition-all duration-300 scale-95 opacity-0 modal-content overflow-hidden border border-slate-100">
            <div class="bg-indigo-600 p-6 flex justify-between items-center text-white">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-plus-circle text-2xl"></i>
                    <h3 class="text-xl font-bold">New Vault Record</h3>
                </div>
                <button type="button" onclick="closeModal('addModal')" class="hover:rotate-90 transition-transform duration-300"><i class="fas fa-times"></i></button>
            </div>
            <form id="addRecordForm" class="p-8 space-y-6" method="POST" action="{{ route('vault-records.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Record Name</label>
                        <input type="text" name="label" value="{{ old('label') }}" placeholder="e.g. Financial Report Q3" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Owner Email</label>
                        <input type="email" name="owner_email" value="{{ old('owner_email', auth()->user()->email) }}" {{ auth()->user()->can('manage-users') ? '' : 'readonly' }} placeholder="owner@example.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Classification</label>
                            <select name="classification" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                                <option value="confidential" @selected(old('classification') === 'confidential')>Confidential</option>
                                <option value="personal" @selected(old('classification') === 'personal')>Personal</option>
                                <option value="work" @selected(old('classification') === 'work')>Work</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Initial Status</label>
                            <select name="is_locked" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                                <option value="1" @selected(old('is_locked', '1') === '1')>Locked</option>
                                <option value="0" @selected(old('is_locked') === '0')>Unlocked</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('addModal')" class="px-6 py-3 text-slate-400 font-bold text-sm hover:text-slate-600 transition-colors">Cancel</button>
                    <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:shadow-xl hover:shadow-indigo-500/20 transition-all active:scale-95">Save Record</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 transform transition-all duration-300 scale-95 opacity-0 modal-content overflow-hidden border border-slate-100">
            <div class="bg-amber-500 p-6 flex justify-between items-center text-white">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-edit text-2xl"></i>
                    <h3 class="text-xl font-bold">Edit Record Details</h3>
                </div>
                <button type="button" onclick="closeModal('editModal')" class="hover:rotate-90 transition-transform duration-300"><i class="fas fa-times"></i></button>
            </div>
            <form id="editRecordForm" class="p-8 space-y-6" method="POST" action="#">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Record Name</label>
                        <input type="text" id="edit_label" name="label" value="" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Owner Email</label>
                        <input type="email" id="edit_owner_email" name="owner_email" value="" {{ auth()->user()->can('manage-users') ? '' : 'readonly' }} class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Classification</label>
                            <select id="edit_classification" name="classification" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                                <option value="confidential">Confidential</option>
                                <option value="personal">Personal</option>
                                <option value="work">Work</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Status</label>
                            <select id="edit_is_locked" name="is_locked" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                                <option value="1">Locked</option>
                                <option value="0">Unlocked</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('editModal')" class="px-6 py-3 text-slate-400 font-bold text-sm hover:text-slate-600 transition-colors">Discard Changes</button>
                    <button type="submit" class="px-8 py-3 bg-amber-500 text-white rounded-xl font-bold text-sm hover:shadow-xl hover:shadow-amber-500/20 transition-all active:scale-95">Update Record</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm mx-4 transform transition-all duration-300 scale-95 opacity-0 modal-content overflow-hidden">
            <div class="p-8 text-center">
                <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-6 shadow-inner">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-3 tracking-tight">Destroy Record?</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-8 font-medium">This action is irreversible. The record and its encryption keys will be purged from the vault.</p>
                <form id="deleteRecordForm" method="POST" action="#" class="flex flex-col space-y-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-3 bg-rose-500 text-white rounded-xl font-bold text-sm hover:bg-rose-600 hover:shadow-lg transition-all active:scale-95">Purge Record</button>
                    <button type="button" onclick="closeModal('deleteModal')" class="w-full py-3 text-slate-400 font-bold text-sm hover:text-slate-600 transition-colors">Cancel</button>
                </form>
            </div>
        </div>
    </div>

    <div id="viewModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 transform transition-all duration-300 scale-95 opacity-0 modal-content overflow-hidden border border-slate-100">
            <div class="bg-indigo-600 p-6 flex justify-between items-center text-white">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-info-circle text-2xl"></i>
                    <h3 class="text-xl font-bold">Record Inspection</h3>
                </div>
                <button type="button" onclick="closeModal('viewModal')" class="hover:rotate-90 transition-transform duration-300"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Resource Name</p>
                        <p id="view_label" class="text-sm font-bold text-slate-700"></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Classification</p>
                        <p id="view_classification" class="text-sm font-bold"></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Encryption Status</p>
                        <p id="view_status" class="text-sm font-bold flex items-center"></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Vaulted Since</p>
                        <p id="view_created" class="text-sm font-bold text-slate-700"></p>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-4 mb-8">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Metadata Hash</p>
                    <p id="view_hash" class="text-[10px] font-mono text-slate-500 break-all leading-relaxed"></p>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal('viewModal')" class="px-8 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all active:scale-95">Close Inspector</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script>
        function showPanelStatus(message, variant) {
            const container = document.querySelector('main .max-w-7xl');
            if (!container) return;

            const existing = document.getElementById('ajaxStatusBanner');
            if (existing) {
                existing.remove();
            }

            const el = document.createElement('div');
            el.id = 'ajaxStatusBanner';

            const isError = variant === 'error';
            el.className = (isError
                ? 'mb-6 bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4 rounded-2xl font-medium'
                : 'mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-2xl font-medium');
            el.textContent = message;

            container.insertBefore(el, container.firstChild);

            window.clearTimeout(window.__ajaxStatusTimer);
            window.__ajaxStatusTimer = window.setTimeout(() => {
                const current = document.getElementById('ajaxStatusBanner');
                if (current) current.remove();
            }, 3500);
        }

        function showFormErrors(form, errors) {
            const existing = form.querySelector('[data-ajax-errors]');
            if (existing) existing.remove();

            const wrapper = document.createElement('div');
            wrapper.setAttribute('data-ajax-errors', '1');
            wrapper.className = 'mb-4 bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4 rounded-2xl font-medium';

            const ul = document.createElement('ul');
            ul.className = 'list-disc pl-6 space-y-1';

            Object.values(errors || {}).flat().forEach((msg) => {
                const li = document.createElement('li');
                li.textContent = msg;
                ul.appendChild(li);
            });

            wrapper.appendChild(ul);
            form.insertBefore(wrapper, form.firstChild);
        }

        function buildVaultRow(record) {
            const classification = record.classification || 'confidential';
            const classificationLabel = classification.charAt(0).toUpperCase() + classification.slice(1);
            const classificationClass = classification === 'confidential'
                ? 'bg-purple-50 text-purple-600'
                : (classification === 'work'
                    ? 'bg-blue-50 text-blue-600'
                    : (classification === 'personal' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-600'));

            const locked = !!record.is_locked;
            const statusClass = locked ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600';
            const statusIcon = locked ? 'fa-lock' : 'fa-unlock';
            const statusLabel = locked ? 'Locked' : 'Unlocked';

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50 transition-colors';
            tr.setAttribute('data-record-id', String(record.id));

            const safeLabel = String(record.label ?? '');
            const safeOwnerEmail = String(record.owner_email ?? '');
            const safeHash = String(record.metadata_hash ?? '');
            const createdDate = String(record.created_date ?? '');
            const updatedDate = String(record.updated_date ?? '');

            tr.innerHTML = `
                <td class="py-5 px-8 whitespace-nowrap">
                    <div class="flex items-center space-x-3">
                        <div class="bg-indigo-50 p-2.5 rounded-xl">
                            <i class="fas fa-folder text-indigo-600 text-sm"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-700"></span>
                    </div>
                </td>
                <td class="py-5 px-8">
                    <p class="text-sm font-medium text-slate-600"></p>
                </td>
                <td class="py-5 px-8">
                    <span class="${classificationClass} px-3 py-1 rounded-lg text-[10px] font-bold uppercase"></span>
                </td>
                <td class="py-5 px-8">
                    <span class="${statusClass} px-3 py-1 rounded-lg text-[10px] font-bold uppercase flex items-center w-fit">
                        <i class="fas ${statusIcon} mr-1.5 text-[8px]"></i> ${statusLabel}
                    </span>
                </td>
                <td class="py-5 px-8 text-center text-xs font-medium text-slate-400"></td>
                <td class="py-5 px-8 text-center">
                    <div class="flex items-center justify-center space-x-2">
                        <button type="button"
                                class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all duration-200"
                                onclick="openVaultViewModal(this)">
                            <i class="fas fa-eye text-xs"></i>
                        </button>
                        <button type="button"
                                class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-amber-500 hover:text-white transition-all duration-200"
                                onclick="openVaultEditModal(this)">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <button type="button"
                                class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white transition-all duration-200"
                                onclick="openVaultDeleteModal(this)">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                    </div>
                </td>
            `;

            const viewBtn = tr.querySelector('button[onclick="openVaultViewModal(this)"]');
            viewBtn.setAttribute('data-id', String(record.id));
            viewBtn.setAttribute('data-label', safeLabel);
            viewBtn.setAttribute('data-classification', classification);
            viewBtn.setAttribute('data-locked', locked ? '1' : '0');
            viewBtn.setAttribute('data-created', createdDate);
            viewBtn.setAttribute('data-hash', safeHash);
            viewBtn.setAttribute('data-owner-email', safeOwnerEmail);

            const editBtn = tr.querySelector('button[onclick="openVaultEditModal(this)"]');
            editBtn.setAttribute('data-id', String(record.id));
            editBtn.setAttribute('data-label', safeLabel);
            editBtn.setAttribute('data-classification', classification);
            editBtn.setAttribute('data-locked', locked ? '1' : '0');
            editBtn.setAttribute('data-owner-email', safeOwnerEmail);

            const delBtn = tr.querySelector('button[onclick="openVaultDeleteModal(this)"]');
            delBtn.setAttribute('data-id', String(record.id));
            delBtn.setAttribute('data-label', safeLabel);

            tr.querySelector('span.text-sm.font-bold.text-slate-700').textContent = safeLabel;
            tr.querySelector('p.text-sm.font-medium.text-slate-600').textContent = safeOwnerEmail;
            tr.querySelector('span.px-3.py-1').textContent = classificationLabel;
            tr.querySelector('td.text-center.text-xs').textContent = updatedDate;

            return tr;
        }

        function openVaultViewModal(button) {
            const label = button.getAttribute('data-label') || '';
            const classification = button.getAttribute('data-classification') || 'confidential';
            const locked = button.getAttribute('data-locked') === '1';
            const created = button.getAttribute('data-created') || '';
            const hash = button.getAttribute('data-hash') || '';
            const classificationText = classification.charAt(0).toUpperCase() + classification.slice(1);

            document.getElementById('view_label').textContent = label;
            document.getElementById('view_created').textContent = created;
            document.getElementById('view_hash').textContent = hash;

            const classificationEl = document.getElementById('view_classification');
            classificationEl.textContent = classificationText;
            classificationEl.className = 'text-sm font-bold ' + (classification === 'confidential' ? 'text-purple-600' : (classification === 'work' ? 'text-blue-600' : 'text-emerald-600'));

            const statusEl = document.getElementById('view_status');
            statusEl.className = 'text-sm font-bold flex items-center ' + (locked ? 'text-emerald-500' : 'text-amber-600');
            statusEl.innerHTML = locked ? '<i class="fas fa-lock mr-2 text-xs"></i> AES-256 Protected' : '<i class="fas fa-unlock mr-2 text-xs"></i> Unlocked';

            openModal('viewModal');
        }

        function openVaultEditModal(button) {
            const id = button.getAttribute('data-id');
            const label = button.getAttribute('data-label') || '';
            const ownerEmail = button.getAttribute('data-owner-email') || '';
            const classification = button.getAttribute('data-classification') || 'confidential';
            const locked = button.getAttribute('data-locked') === '1';

            document.getElementById('edit_label').value = label;
            document.getElementById('edit_owner_email').value = ownerEmail;
            document.getElementById('edit_classification').value = classification;
            document.getElementById('edit_is_locked').value = locked ? '1' : '0';

            const form = document.getElementById('editRecordForm');
            form.action = "{{ url('vault-records') }}/" + id;
            openModal('editModal');
        }

        function openVaultDeleteModal(button) {
            const id = button.getAttribute('data-id');
            const form = document.getElementById('deleteRecordForm');
            form.action = "{{ url('vault-records') }}/" + id;
            form.dataset.recordId = id;
            openModal('deleteModal');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const addForm = document.getElementById('addRecordForm');
            if (addForm) {
                addForm.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(addForm);
                    const res = await fetch(addForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    if (res.status === 422) {
                        const payload = await res.json();
                        showFormErrors(addForm, payload.errors || {});
                        return;
                    }

                    const payload = await res.json();
                    if (!payload.ok) {
                        showPanelStatus(payload.message || 'Failed to save record.', 'error');
                        return;
                    }

                    const tbody = document.querySelector('table tbody');
                    if (tbody && payload.record) {
                        tbody.insertBefore(buildVaultRow(payload.record), tbody.firstChild);
                    }

                    addForm.reset();
                    closeModal('addModal');
                    showPanelStatus(payload.message || 'Record saved successfully.', 'success');
                });
            }

            const editForm = document.getElementById('editRecordForm');
            if (editForm) {
                editForm.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(editForm);
                    const res = await fetch(editForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    if (res.status === 422) {
                        const payload = await res.json();
                        showFormErrors(editForm, payload.errors || {});
                        return;
                    }

                    const payload = await res.json();
                    if (!payload.ok) {
                        showPanelStatus(payload.message || 'Failed to update record.', 'error');
                        return;
                    }

                    if (payload.record) {
                        const oldRow = document.querySelector(`tr[data-record-id="${payload.record.id}"]`);
                        const newRow = buildVaultRow(payload.record);
                        if (oldRow && oldRow.parentNode) {
                            oldRow.parentNode.replaceChild(newRow, oldRow);
                        }
                    }

                    closeModal('editModal');
                    showPanelStatus(payload.message || 'Record updated successfully.', 'success');
                });
            }

            const deleteForm = document.getElementById('deleteRecordForm');
            if (deleteForm) {
                deleteForm.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(deleteForm);
                    const res = await fetch(deleteForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    const payload = await res.json();
                    if (!payload.ok) {
                        showPanelStatus(payload.message || 'Failed to delete record.', 'error');
                        return;
                    }

                    const recordId = payload.deleted_id || deleteForm.dataset.recordId;
                    if (recordId) {
                        const row = document.querySelector(`tr[data-record-id="${recordId}"]`);
                        if (row) row.remove();
                    }

                    closeModal('deleteModal');
                    showPanelStatus(payload.message || 'Record deleted successfully.', 'success');
                });
            }
        });
    </script>
@endsection
