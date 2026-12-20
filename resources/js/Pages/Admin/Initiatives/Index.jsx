import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import DeleteConfirmModal from '@/Components/Admin/DeleteConfirmModal';
import { STATUS_BADGES } from '@/Components/Admin/InitiativeForm';
import Pagination from '@/Components/Admin/Pagination';
import TableEmptyRow from '@/Components/Admin/TableEmptyRow';
import useCan from '@/hooks/useCan';
import { Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Index({ initiatives, stats, filters, statuses, flash }) {
    const { can } = useCan();
    const [query, setQuery] = useState(filters.query || '');
    const [itemToDelete, setItemToDelete] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const canEdit = can('admin.initiatives.edit');

    const applyFilters = (changes) => {
        const next = { ...filters, query, ...changes };
        router.get(
            route('admin.initiatives.index'),
            Object.fromEntries(Object.entries(next).filter(([, value]) => value)),
            { preserveState: true, replace: true, preserveScroll: true },
        );
    };

    useEffect(() => {
        if (query === (filters.query || '')) {
            return undefined;
        }

        const timer = setTimeout(() => applyFilters({ query }), 350);

        return () => clearTimeout(timer);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [query]);

    const rows = initiatives.data || [];

    return (
        <AdminUiPage
            title="البرامج والمبادرات"
            subtitle="المبادرات المعتمدة المنشورة فقط تظهر في الموقع؛ أول ثلاث منها على الصفحة الرئيسية"
            flash={flash}
            chips={[
                { label: 'الإجمالي', value: stats.total, icon: 'ri-seedling-line' },
                { label: 'منشورة', value: stats.published, icon: 'ri-eye-line' },
                { label: 'غير منشورة', value: stats.hidden, icon: 'ri-eye-off-line' },
            ]}
            actions={
                can('admin.initiatives.create') && (
                    <Link href={route('admin.initiatives.create')} className="admin-btn admin-btn-primary">
                        <i className="ri-add-line" />
                        مبادرة جديدة
                    </Link>
                )
            }
        >
            <DeleteConfirmModal
                show={Boolean(itemToDelete)}
                message={itemToDelete ? `هل أنت متأكد من حذف «${itemToDelete.title_ar}»؟` : ''}
                processing={deleting}
                onConfirm={() => {
                    if (!itemToDelete || deleting) {
                        return;
                    }
                    setDeleting(true);
                    router.delete(route('admin.initiatives.destroy', itemToDelete.id), {
                        preserveScroll: true,
                        onFinish: () => {
                            setDeleting(false);
                            setItemToDelete(null);
                        },
                    });
                }}
                onCancel={() => !deleting && setItemToDelete(null)}
            />

            <AdminPanel title="قائمة المبادرات" icon="ri-seedling-line">
                <div className="card-toolbar mb-3">
                    <div className="admin-filters w-100 d-flex flex-wrap gap-2 align-items-center">
                        <div className="search-input-wrap flex-grow-1">
                            <i className="ri-search-line" />
                            <input
                                type="search"
                                className="form-control"
                                placeholder="بحث بالاسم أو الموقع..."
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                            />
                        </div>
                        <select
                            className="form-select w-auto"
                            value={filters.status || ''}
                            onChange={(e) => applyFilters({ status: e.target.value })}
                        >
                            <option value="">كل الحالات</option>
                            {statuses.map((status) => (
                                <option key={status.value} value={status.value}>
                                    {status.label}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>

                <div className="admin-table-wrap">
                    <table className="admin-data-table">
                        <thead>
                            <tr>
                                <th>المبادرة</th>
                                <th>موقع التنفيذ</th>
                                <th>الحالة</th>
                                <th>الترتيب</th>
                                <th>النشر</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((item) => (
                                <tr key={item.id}>
                                    <td>
                                        <div className="team-member-row">
                                            <span className="team-member-avatar is-md">
                                                {item.image_url ? <img src={item.image_url} alt="" loading="lazy" /> : <i className="ri-seedling-line" />}
                                            </span>
                                            <span>
                                                <strong>{item.title_ar}</strong>
                                                {item.title_en && (
                                                    <span className="small text-muted" dir="ltr">
                                                        {item.title_en}
                                                    </span>
                                                )}
                                            </span>
                                        </div>
                                    </td>
                                    <td>{item.location_ar}</td>
                                    <td>
                                        <span className={`admin-badge ${STATUS_BADGES[item.status] || 'admin-badge-muted'}`}>
                                            {item.status_label}
                                        </span>
                                    </td>
                                    <td>{item.sort_order}</td>
                                    <td>
                                        <button
                                            type="button"
                                            className={`admin-badge ${item.is_published ? 'admin-badge-success' : 'admin-badge-warning'} border-0`}
                                            disabled={!canEdit}
                                            title={canEdit ? 'تبديل النشر' : undefined}
                                            onClick={() =>
                                                router.post(route('admin.initiatives.toggle-publish', item.id), {}, { preserveScroll: true })
                                            }
                                        >
                                            {item.is_published ? 'منشورة' : 'غير منشورة'}
                                        </button>
                                    </td>
                                    <td>
                                        <div className="admin-action-group">
                                            {canEdit && (
                                                <Link
                                                    href={route('admin.initiatives.edit', item.id)}
                                                    className="admin-action-btn admin-action-edit"
                                                    title="تعديل"
                                                >
                                                    <i className="ri-edit-line" />
                                                </Link>
                                            )}
                                            {can('admin.initiatives.delete') && (
                                                <button
                                                    type="button"
                                                    className="admin-action-btn admin-action-delete"
                                                    title="حذف"
                                                    onClick={() => setItemToDelete(item)}
                                                >
                                                    <i className="ri-delete-bin-line" />
                                                </button>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {rows.length === 0 && <TableEmptyRow colSpan={6}>لا توجد مبادرات.</TableEmptyRow>}
                        </tbody>
                    </table>
                </div>

                <Pagination paginator={initiatives} />
            </AdminPanel>
        </AdminUiPage>
    );
}
