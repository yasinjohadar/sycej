import MediaField from '@/Components/Admin/MediaField';
import { Link } from '@inertiajs/react';

export const STATUS_BADGES = {
    proposed: 'admin-badge-muted',
    in_progress: 'admin-badge-warning',
    completed: 'admin-badge-success',
};

export function emptyInitiative() {
    return {
        title_ar: '',
        title_en: '',
        location_ar: '',
        location_en: '',
        status: 'proposed',
        image_url: '',
        summary_ar: '',
        summary_en: '',
        description_ar: '',
        description_en: '',
        is_published: false,
        sort_order: 0,
    };
}

export function initiativeFormData(initiative) {
    return {
        title_ar: initiative.title_ar || '',
        title_en: initiative.title_en || '',
        location_ar: initiative.location_ar || '',
        location_en: initiative.location_en || '',
        status: initiative.status,
        image_url: initiative.image_url || '',
        summary_ar: initiative.summary_ar || '',
        summary_en: initiative.summary_en || '',
        description_ar: initiative.description_ar || '',
        description_en: initiative.description_en || '',
        is_published: Boolean(initiative.is_published),
        sort_order: initiative.sort_order ?? 0,
    };
}

function Field({ label, error, hint, children, className = 'col-md-6' }) {
    return (
        <div className={className}>
            <label className="form-label">{label}</label>
            {children}
            {hint && !error && <div className="form-text">{hint}</div>}
            {error && <div className="invalid-feedback d-block">{error}</div>}
        </div>
    );
}

function Preview({ data, statuses }) {
    const status = statuses.find((item) => item.value === data.status);

    return (
        <div className="publication-preview">
            <div className="publication-preview__cover is-wide">
                {data.image_url ? <img src={data.image_url} alt="" /> : <i className="ri-seedling-line" />}
            </div>
            <span className={`admin-badge ${STATUS_BADGES[data.status] || 'admin-badge-muted'}`}>{status?.label}</span>
            <strong>{data.title_ar || 'اسم المبادرة'}</strong>
            <span className="small text-muted">
                <i className="ri-map-pin-line" /> {data.location_ar || 'موقع التنفيذ'}
            </span>
        </div>
    );
}

export default function InitiativeForm({ data, setData, errors, processing, onSubmit, submitLabel, statuses }) {
    const input = (name, props = {}) => (
        <input
            className={`form-control${errors[name] ? ' is-invalid' : ''}`}
            value={data[name]}
            onChange={(e) => setData(name, e.target.value)}
            {...props}
        />
    );

    const textarea = (name, rows, props = {}) => (
        <textarea
            rows={rows}
            className={`form-control${errors[name] ? ' is-invalid' : ''}`}
            value={data[name]}
            onChange={(e) => setData(name, e.target.value)}
            {...props}
        />
    );

    return (
        <form onSubmit={onSubmit}>
            <div className="row g-4">
                <div className="col-xl-8">
                    <div className="row g-3">
                        <div className="col-12">
                            <label className="form-label">حالة المبادرة</label>
                            <div className="d-flex flex-wrap gap-2">
                                {statuses.map((status) => (
                                    <button
                                        key={status.value}
                                        type="button"
                                        className={`admin-btn ${data.status === status.value ? 'admin-btn-primary' : 'admin-btn-ghost'}`}
                                        aria-pressed={data.status === status.value}
                                        onClick={() => setData('status', status.value)}
                                    >
                                        {status.label}
                                    </button>
                                ))}
                            </div>
                            {errors.status && <div className="invalid-feedback d-block">{errors.status}</div>}
                        </div>

                        <Field label="اسم المبادرة (عربي)" error={errors.title_ar}>
                            {input('title_ar', { required: true })}
                        </Field>
                        <Field label="اسم المبادرة (إنجليزي)" error={errors.title_en} hint="اختياري — يُستخدم الاسم العربي إن تُرك فارغاً.">
                            {input('title_en', { dir: 'ltr' })}
                        </Field>

                        <Field label="موقع التنفيذ (عربي)" error={errors.location_ar}>
                            {input('location_ar', { required: true, placeholder: 'مثال: ريف حلب الشمالي' })}
                        </Field>
                        <Field label="موقع التنفيذ (إنجليزي)" error={errors.location_en} hint="اختياري">
                            {input('location_en', { dir: 'ltr', placeholder: 'e.g. Northern Aleppo countryside' })}
                        </Field>

                        <Field label="ملخص قصير (عربي)" error={errors.summary_ar} hint="يظهر على البطاقة؛ اختياري.">
                            {textarea('summary_ar', 3)}
                        </Field>
                        <Field label="ملخص قصير (إنجليزي)" error={errors.summary_en} hint="اختياري">
                            {textarea('summary_en', 3, { dir: 'ltr' })}
                        </Field>

                        <Field label="التفاصيل (عربي)" error={errors.description_ar} hint="تظهر في صفحة تفاصيل المبادرة.">
                            {textarea('description_ar', 7)}
                        </Field>
                        <Field label="التفاصيل (إنجليزي)" error={errors.description_en} hint="اختياري">
                            {textarea('description_en', 7, { dir: 'ltr' })}
                        </Field>

                        <Field label="الترتيب" error={errors.sort_order} hint="الأصغر يظهر أولاً." className="col-md-4">
                            {input('sort_order', { type: 'number', min: 0 })}
                        </Field>

                        <div className="col-12">
                            <MediaField
                                label="صورة المبادرة"
                                previewUrl={data.image_url || null}
                                error={errors.image_url}
                                allowUpload={false}
                                onPick={(item) => setData('image_url', item.url)}
                                onClear={() => setData('image_url', '')}
                            />
                        </div>

                        <div className="col-12">
                            <label className="d-inline-flex align-items-center gap-2 mb-0">
                                <input
                                    type="checkbox"
                                    checked={data.is_published}
                                    onChange={(e) => setData('is_published', e.target.checked)}
                                />
                                مبادرة معتمدة — تُنشر في الموقع
                            </label>
                            <div className="form-text">لا تُعرض في الموقع إلا المبادرات المعتمدة المنشورة.</div>
                        </div>
                    </div>
                </div>

                <div className="col-xl-4">
                    <div className="media-appearance-aside">
                        <p className="form-label mb-2">معاينة البطاقة</p>
                        <Preview data={data} statuses={statuses} />
                    </div>
                </div>

                <div className="col-12 d-flex gap-2">
                    <button type="submit" className="admin-btn admin-btn-primary" disabled={processing}>
                        <i className="ri-save-line" />
                        {submitLabel}
                    </button>
                    <Link href={route('admin.initiatives.index')} className="admin-btn admin-btn-ghost">
                        إلغاء
                    </Link>
                </div>
            </div>
        </form>
    );
}
