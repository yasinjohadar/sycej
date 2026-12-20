import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import DeleteConfirmModal from '@/Components/Admin/DeleteConfirmModal';
import Pagination from '@/Components/Admin/Pagination';
import TableEmptyRow from '@/Components/Admin/TableEmptyRow';
import useCan from '@/hooks/useCan';
import { Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export const STATUS_BADGES = {
    pending: 'admin-badge-warning',
    accepted: 'admin-badge-success',
    rejected: 'admin-badge-danger',
};

export default function Index({ applications, stats, filters, options, flash }) {
    const { can } = useCan();
    const [query, setQuery] = useState(filters.query || '');
    const [itemToDelete, setItemToDelete] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const activeFilters = (changes = {}) =>
        Object.fromEntries(Object.entries({ ...filters, query, ...changes }).filter(([, value]) => value));

    const applyFilters = (changes) => {
        router.get(route('admin.membership-applications.index'), activeFilters(changes), {
            preserveState: true,
            replace: true,
            preserveScroll: true,
        });
    };

    useEffect(() => {
        if (query === (filters.query || '')) {
            return undefined;
        }

        const timer = setTimeout(() => applyFilters({ query }), 350);

        return () => clearTimeout(timer);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [query]);

    const rows = applications.data || [];
    const statusTabs = [{ value: '', label: 'الكل' }, ...options.statuses];

    return (
        <AdminUiPage
            title="طلبات العضوية"
            subtitle="الطلبات الواردة من نموذج العضوية في الموقع: مراجعتها وقبولها أو رفضها وتصديرها"
            flash={flash}
            chips={[
                { label: 'الإجمالي', value: stats.total, icon: 'ri-inbox-line' },
                { label: 'قيد المراجعة', value: stats.pending, icon: 'ri-time-line' },
                { label: 'مقبولة', value: stats.accepted, icon: 'ri-checkbox-circle-line' },
                { label: 'مرفوضة', value: stats.rejected, icon: 'ri-close-circle-line' },
            ]}
            actions={
                can('admin.membership-applications.export') && (
                    <a
                        href={route('admin.membership-applications.export', activeFilters())}
                        className="admin-btn admin-btn-primary"
                    >
                        <i className="ri-file-excel-2-line" />
                        تصدير إلى Excel
                    </a>
                )
            }
        >
            <DeleteConfirmModal
                show={Boolean(itemToDelete)}
                message={itemToDelete ? `هل أنت متأكد من حذف طلب «${itemToDelete.full_name}»؟ سيُحذف ملف السيرة الذاتية أيضاً.` : ''}
                processing={deleting}
                onConfirm={() => {
                    if (!itemToDelete || deleting) {
                        return;
                    }
                    setDeleting(true);
                    router.delete(route('admin.membership-applications.destroy', itemToDelete.id), {
                        preserveScroll: true,
                        onFinish: () => {
                            setDeleting(false);
                            setItemToDelete(null);
                        },
                    });
                }}
                onCancel={() => !deleting && setItemToDelete(null)}
            />

            <AdminPanel title="قائمة الطلبات" icon="ri-user-star-line">
                <div className="card-toolbar mb-3">
                    <div className="admin-filters w-100 d-flex flex-wrap gap-2 align-items-center">
                        <div className="search-input-wrap flex-grow-1">
                            <i className="ri-search-line" />
                            <input
                                type="search"
                                className="form-control"
                                placeholder="بحث بالاسم أو البريد أو الهاتف أو الاختصاص..."
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                            />
                        </div>
                        <div className="d-flex flex-wrap gap-1">
                            {statusTabs.map((tab) => (
                                <button
                                    key={tab.value || 'all'}
                                    type="button"
                                    className={`admin-btn ${(filters.status || '') === tab.value ? 'admin-btn-primary' : 'admin-btn-ghost'}`}
                                    onClick={() => applyFilters({ status: tab.value })}
                                >
                                    {tab.label}
                                </button>
                            ))}
                        </div>
                        <select
                            className="form-select w-auto"
                            value={filters.category || ''}
                            onChange={(e) => applyFilters({ category: e.target.value })}
                        >
                            <option value="">كل الفئات</option>
                            {options.categories.map((category) => (
                                <option key={category.value} value={category.value}>
                                    {category.label}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>

                <div className="admin-table-wrap">
                    <table className="admin-data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المتقدّم</th>
                                <th>الفئة</th>
                                <th>الاختصاص</th>
                                <th>الإقامة</th>
                                <th>تاريخ التقديم</th>
                                <th>الحالة</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((item) => (
                                <tr key={item.id}>
                                    <td>{item.id}</td>
                                    <td>
                                        <strong>{item.full_name}</strong>
                                        <div className="small text-muted" dir="ltr">
                                            {item.email}
                                        </div>
                                    </td>
                                    <td>
                                        <span className="admin-badge admin-badge-info">{item.category_label}</span>
                                    </td>
                                    <td>
                                        <div>{item.specialization}</div>
                                        <div className="small text-muted">
                                            {item.years_of_experience} سنوات خبرة
                                        </div>
                                    </td>
                                    <td>
                                        {item.city}، {item.country}
                                    </td>
                                    <td dir="ltr" className="text-nowrap">
                                        {item.created_at}
                                    </td>
                                    <td>
                                        <span className={`admin-badge ${STATUS_BADGES[item.status] || 'admin-badge-muted'}`}>
                                            {item.status_label}
                                        </span>
                                    </td>
                                    <td>
                                        <div className="admin-action-group">
                                            {can('admin.membership-applications.show') && (
                                                <Link
                                                    href={route('admin.membership-applications.show', item.id)}
                                                    className="admin-action-btn admin-action-edit"
                                                    title="عرض ومراجعة"
                                                >
                                                    <i className="ri-eye-line" />
                                                </Link>
                                            )}
                                            {can('admin.membership-applications.delete') && (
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
                            {rows.length === 0 && <TableEmptyRow colSpan={8}>لا توجد طلبات مطابقة.</TableEmptyRow>}
                        </tbody>
                    </table>
                </div>

                <Pagination paginator={applications} />
            </AdminPanel>
        </AdminUiPage>
    );
}
