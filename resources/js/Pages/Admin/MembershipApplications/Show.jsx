import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import DeleteConfirmModal from '@/Components/Admin/DeleteConfirmModal';
import useCan from '@/hooks/useCan';
import { Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import { STATUS_BADGES } from './Index';

function Detail({ label, children, ltr = false }) {
    return (
        <div className="col-md-6">
            <div className="small text-muted mb-1">{label}</div>
            <div className="fw-semibold" dir={ltr ? 'ltr' : undefined} style={ltr ? { textAlign: 'right' } : undefined}>
                {children || '—'}
            </div>
        </div>
    );
}

export default function Show({ application, options, flash }) {
    const { can } = useCan();
    const canReview = can('admin.membership-applications.edit');
    const [confirmDelete, setConfirmDelete] = useState(false);
    const [deleting, setDeleting] = useState(false);

    const form = useForm({
        status: application.status,
        category: application.category,
        review_note: application.review_note || '',
    });

    const submitReview = (status) => {
        form.transform((data) => ({ ...data, status }));
        form.post(route('admin.membership-applications.review', application.id), { preserveScroll: true });
    };

    return (
        <AdminUiPage
            title={application.full_name}
            eyebrow="طلبات العضوية"
            eyebrowIcon="ri-user-star-line"
            subtitle={`طلب رقم ${application.id} — قُدّم في ${application.created_at}`}
            flash={flash}
            chips={[
                { label: 'الفئة', value: application.category_label, icon: 'ri-medal-line' },
                { label: 'الحالة', value: application.status_label, icon: 'ri-flag-line' },
            ]}
            actions={
                <>
                    <Link href={route('admin.membership-applications.index')} className="admin-btn admin-btn-ghost">
                        <i className="ri-arrow-right-line" />
                        كل الطلبات
                    </Link>
                    {can('admin.membership-applications.delete') && (
                        <button type="button" className="admin-btn admin-btn-danger" onClick={() => setConfirmDelete(true)}>
                            <i className="ri-delete-bin-line" />
                            حذف
                        </button>
                    )}
                </>
            }
        >
            <DeleteConfirmModal
                show={confirmDelete}
                message={`هل أنت متأكد من حذف طلب «${application.full_name}»؟ سيُحذف ملف السيرة الذاتية أيضاً.`}
                processing={deleting}
                onConfirm={() => {
                    setDeleting(true);
                    router.delete(route('admin.membership-applications.destroy', application.id), {
                        onFinish: () => setDeleting(false),
                    });
                }}
                onCancel={() => !deleting && setConfirmDelete(false)}
            />

            <div className="row g-4">
                <div className="col-lg-8">
                    <AdminPanel title="بيانات المتقدّم" icon="ri-user-line">
                        <div className="row g-4">
                            <Detail label="الاسم الكامل">{application.full_name}</Detail>
                            <Detail label="البريد الإلكتروني" ltr>
                                <a href={`mailto:${application.email}`}>{application.email}</a>
                            </Detail>
                            <Detail label="رقم الهاتف" ltr>
                                <a href={`tel:${application.phone.replace(/[^+0-9]/g, '')}`}>{application.phone}</a>
                            </Detail>
                            <Detail label="دولة الإقامة والمدينة">
                                {application.country}، {application.city}
                            </Detail>
                            <Detail label="فئة العضوية المطلوبة">{application.category_label}</Detail>
                            <Detail label="المؤهل العلمي">{application.qualification}</Detail>
                            <Detail label="الاختصاص">{application.specialization}</Detail>
                            <Detail label="سنوات الخبرة">{application.years_of_experience}</Detail>
                            <Detail label="جهة العمل">{application.employer}</Detail>
                            <Detail label="لغة النموذج">{application.locale === 'en' ? 'الإنجليزية' : 'العربية'}</Detail>
                            <div className="col-12">
                                <div className="small text-muted mb-1">سبب الانضمام</div>
                                <p className="mb-0" style={{ whiteSpace: 'pre-line', lineHeight: 1.9 }}>
                                    {application.motivation}
                                </p>
                            </div>
                            <div className="col-12">
                                <div className="small text-muted mb-1">السيرة الذاتية</div>
                                {application.has_cv ? (
                                    <a
                                        href={route('admin.membership-applications.cv', application.id)}
                                        className="admin-btn admin-btn-ghost"
                                    >
                                        <i className="ri-download-2-line" />
                                        تنزيل {application.cv_original_name}
                                    </a>
                                ) : (
                                    <span className="text-muted">لم تُرفق سيرة ذاتية.</span>
                                )}
                            </div>
                            <div className="col-12 small text-muted">
                                <i className="ri-shield-check-line" /> وافق المتقدّم على شروط العضوية وسياسة الخصوصية في{' '}
                                <span dir="ltr">{application.consented_at}</span>
                            </div>
                        </div>
                    </AdminPanel>
                </div>

                <div className="col-lg-4">
                    <AdminPanel title="المراجعة والقرار" icon="ri-scales-3-line">
                        <div className="mb-3">
                            <span className={`admin-badge ${STATUS_BADGES[application.status] || 'admin-badge-muted'}`}>
                                {application.status_label}
                            </span>
                            {application.reviewed_at && (
                                <div className="small text-muted mt-2">
                                    {application.reviewer ? `بواسطة ${application.reviewer} — ` : ''}
                                    <span dir="ltr">{application.reviewed_at}</span>
                                </div>
                            )}
                        </div>

                        {canReview ? (
                            <>
                                <div className="mb-3">
                                    <label className="form-label" htmlFor="review-category">
                                        فئة العضوية
                                    </label>
                                    <select
                                        id="review-category"
                                        className={`form-select${form.errors.category ? ' is-invalid' : ''}`}
                                        value={form.data.category}
                                        onChange={(e) => form.setData('category', e.target.value)}
                                    >
                                        {options.categories.map((category) => (
                                            <option key={category.value} value={category.value}>
                                                {category.label}
                                            </option>
                                        ))}
                                    </select>
                                    {form.errors.category && <div className="invalid-feedback">{form.errors.category}</div>}
                                </div>

                                <div className="mb-3">
                                    <label className="form-label" htmlFor="review-note">
                                        ملاحظة المراجعة (داخلية)
                                    </label>
                                    <textarea
                                        id="review-note"
                                        rows={4}
                                        className={`form-control${form.errors.review_note ? ' is-invalid' : ''}`}
                                        value={form.data.review_note}
                                        onChange={(e) => form.setData('review_note', e.target.value)}
                                        placeholder="سبب القبول أو الرفض، أو أي ملاحظة للفريق"
                                    />
                                    {form.errors.review_note && <div className="invalid-feedback">{form.errors.review_note}</div>}
                                </div>

                                <div className="d-grid gap-2">
                                    <button
                                        type="button"
                                        className="admin-btn admin-btn-primary"
                                        disabled={form.processing}
                                        onClick={() => submitReview('accepted')}
                                    >
                                        <i className="ri-checkbox-circle-line" />
                                        قبول الطلب
                                    </button>
                                    <button
                                        type="button"
                                        className="admin-btn admin-btn-danger"
                                        disabled={form.processing}
                                        onClick={() => submitReview('rejected')}
                                    >
                                        <i className="ri-close-circle-line" />
                                        رفض الطلب
                                    </button>
                                    {application.status !== 'pending' && (
                                        <button
                                            type="button"
                                            className="admin-btn admin-btn-ghost"
                                            disabled={form.processing}
                                            onClick={() => submitReview('pending')}
                                        >
                                            <i className="ri-arrow-go-back-line" />
                                            إعادة إلى قيد المراجعة
                                        </button>
                                    )}
                                </div>
                            </>
                        ) : (
                            application.review_note && <p className="mb-0">{application.review_note}</p>
                        )}
                    </AdminPanel>
                </div>
            </div>
        </AdminUiPage>
    );
}
