import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import DeleteConfirmModal from '@/Components/Admin/DeleteConfirmModal';
import Pagination from '@/Components/Admin/Pagination';
import TableEmptyRow from '@/Components/Admin/TableEmptyRow';
import useCan from '@/hooks/useCan';
import { Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Index({ publications, stats, filters, types, flash }) {
    const { can } = useCan();
    const [query, setQuery] = useState(filters.query || '');
    const [itemToDelete, setItemToDelete] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const canEdit = can('admin.publications.edit');

    const applyFilters = (changes) => {
        const next = { ...filters, query, ...changes };
        router.get(
            route('admin.publications.index'),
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

    const rows = publications.data || [];

    return (
        <AdminUiPage
            title="الإصدارات"
            subtitle="الدراسات والتقارير وأوراق الموقف والتشريعات والخرائط؛ يظهر أحدث ثلاثة منها على الصفحة الرئيسية"
            flash={flash}
            chips={[
                { label: 'الإجمالي', value: stats.total, icon: 'ri-book-open-line' },
                { label: 'منشورة', value: stats.published, icon: 'ri-eye-line' },
                { label: 'مخفية', value: stats.hidden, icon: 'ri-eye-off-line' },
            ]}
            actions={
                can('admin.publications.create') && (
                    <Link href={route('admin.publications.create')} className="admin-btn admin-btn-primary">
                        <i className="ri-add-line" />
                        إصدار جديد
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
                    router.delete(route('admin.publications.destroy', itemToDelete.id), {
                        preserveScroll: true,
                        onFinish: () => {
                            setDeleting(false);
                            setItemToDelete(null);
                        },
                    });
                }}
                onCancel={() => !deleting && setItemToDelete(null)}
            />

            <AdminPanel title="قائمة الإصدارات" icon="ri-book-open-line">
                <div className="card-toolbar mb-3">
                    <div className="admin-filters w-100 d-flex flex-wrap gap-2 align-items-center">
                        <div className="search-input-wrap flex-grow-1">
                            <i className="ri-search-line" />
                            <input
                                type="search"
                                className="form-control"
                                placeholder="بحث بالعنوان..."
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                            />
                        </div>
                        <select
                            className="form-select w-auto"
                            value={filters.type || ''}
                            onChange={(e) => applyFilters({ type: e.target.value })}
                        >
                            <option value="">كل الأنواع</option>
                            {types.map((type) => (
                                <option key={type.value} value={type.value}>
                                    {type.label}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>

                <div className="admin-table-wrap">
                    <table className="admin-data-table">
                        <thead>
                            <tr>
                                <th>الإصدار</th>
                                <th>النوع</th>
                                <th>تاريخ النشر</th>
                                <th>الظهور</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((item) => (
                                <tr key={item.id}>
                                    <td>
                                        <div className="team-member-row">
                                            <span className="team-member-avatar is-md">
                                                {item.cover_url ? <img src={item.cover_url} alt="" loading="lazy" /> : <i className="ri-book-open-line" />}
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
                                    <td>
                                        <span className="admin-badge admin-badge-info">{item.type_label}</span>
                                    </td>
                                    <td dir="ltr" className="text-nowrap">
                                        {item.published_on}
                                    </td>
                                    <td>
                                        <button
                                            type="button"
                                            className={`admin-badge ${item.is_published ? 'admin-badge-success' : 'admin-badge-warning'} border-0`}
                                            disabled={!canEdit}
                                            title={canEdit ? 'تبديل الظهور' : undefined}
                                            onClick={() =>
                                                router.post(route('admin.publications.toggle-publish', item.id), {}, { preserveScroll: true })
                                            }
                                        >
                                            {item.is_published ? 'منشور' : 'مخفي'}
                                        </button>
                                    </td>
                                    <td>
                                        <div className="admin-action-group">
                                            <a href={item.url} target="_blank" rel="noopener noreferrer" className="admin-action-btn" title="فتح الإصدار">
                                                <i className="ri-external-link-line" />
                                            </a>
                                            {canEdit && (
                                                <Link
                                                    href={route('admin.publications.edit', item.id)}
                                                    className="admin-action-btn admin-action-edit"
                                                    title="تعديل"
                                                >
                                                    <i className="ri-edit-line" />
                                                </Link>
                                            )}
                                            {can('admin.publications.delete') && (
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
                            {rows.length === 0 && <TableEmptyRow colSpan={5}>لا توجد إصدارات.</TableEmptyRow>}
                        </tbody>
                    </table>
                </div>

                <Pagination paginator={publications} />
            </AdminPanel>
        </AdminUiPage>
    );
}
