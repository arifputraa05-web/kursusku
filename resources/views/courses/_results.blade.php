<div id="course-results">
    <div class="kk-table-box">
        <table class="kk-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Nama Kursus</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Status</th>
                    <th style="min-width: 210px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $courses->firstItem() + $loop->index }}</td>
                        <td>
                            @if($course->imageUrl())
                                <img src="{{ $course->imageUrl() }}"
                                     alt="Foto {{ $course->name }}"
                                     style="width: 56px; height: 40px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; display: block;">
                            @else
                                <span style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 40px; border-radius: 8px; background-color: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 600;">
                                    No Foto
                                </span>
                            @endif
                        </td>
                        <td><span class="kk-code">{{ $course->code }}</span></td>
                        <td><strong>{{ $course->name }}</strong></td>
                        <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                        <td>{{ $course->quota }}</td>
                        <td>
                            @if($course->status === 'open')
                                <span class="kk-badge kk-badge-open">● Open</span>
                            @elseif($course->status === 'closed')
                                <span class="kk-badge kk-badge-closed">● Closed</span>
                            @else
                                <span class="kk-badge kk-badge-draft">● Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="kk-actions">
                                <a href="{{ route('courses.show', $course) }}" class="kk-act-btn kk-act-detail">
                                    Detail
                                </a>
                                <a href="{{ route('courses.edit', $course) }}" class="kk-act-btn kk-act-edit">
                                    Edit
                                </a>
                                @if(auth()->check() && auth()->user()->role === 'admin')
                                    <form action="{{ route('courses.destroy', $course) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="kk-act-btn kk-act-delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: #64748b; padding: 28px 16px;">
                            Tidak ada kursus yang sesuai pencarian/filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($courses->hasPages())
        <div class="kk-pagination-wrap">
            <div class="kk-pagination-info">
                Menampilkan <strong>{{ $courses->firstItem() }}</strong>–<strong>{{ $courses->lastItem() }}</strong>
                dari <strong>{{ $courses->total() }}</strong> data
                (Halaman {{ $courses->currentPage() }} dari {{ $courses->lastPage() }})
            </div>

            <div class="kk-pagination-links">
                {{ $courses->links() }}
            </div>
        </div>
    @endif
</div>