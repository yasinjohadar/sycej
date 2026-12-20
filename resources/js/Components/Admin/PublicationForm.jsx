import MediaField from '@/Components/Admin/MediaField';
import { Link } from '@inertiajs/react';

export function emptyPublication() {
    return {
        type: 'study',
        title_ar: '',
        title_en: '',
        cover_url: '',
        url: '',
        published_on: new Date().toISOString().slice(0, 10),
        is_published: true,
    };
}

export function publicationFormData(publication) {
    return {
        type: publication.type,
        title_ar: publication.title_ar || '',
        title_en: publication.title_en || '',
        cover_url: publication.cover_url || '',
        url: publication.url || '',
        published_on: publication.published_on || '',
        is_published: Boolean(publication.is_published),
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

/**
 * Mirrors the publication card on the home page so editors see the result before saving.
 */
function Preview({ data, types }) {
    const type = types.find((item) => item.value === data.type);

    return (
        <div className="publication-preview">
            <div className="publication-preview__cover">
                {data.cover_url ? <img src={data.cover_url} alt="" /> : <i className="ri-book-open-line" />}
            </div>
            <span className="admin-badge admin-badge-info">{type?.label}</span>
            <strong>{data.title_ar || 'عنوان الإصدار'}</strong>
            <span className="small text-muted" dir="ltr">
                {data.published_on}
            </span>
        </div>
    );
}

export default function PublicationForm({ data, setData, errors, processing, onSubmit, submitLabel, types }) {
    const input = (name, props = {}) => (
        <input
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
                        <Field label="نوع الإصدار" error={errors.type} className="col-md-6">
                            <select
                                className={`form-select${errors.type ? ' is-invalid' : ''}`}
                                value={data.type}
                                onChange={(e) => setData('type', e.target.value)}
                            >
                                {types.map((type) => (
                                    <option key={type.value} value={type.value}>
                                        {type.label}
                                    </option>
                                ))}
                            </select>
                        </Field>
                        <Field label="تاريخ النشر" error={errors.published_on} hint="يظهر الأحدث أولاً." className="col-md-6">
                            {input('published_on', { type: 'date', required: true })}
                        </Field>

                        <Field label="العنوان (عربي)" error={errors.title_ar}>
                            {input('title_ar', { required: true })}
                        </Field>
                        <Field label="العنوان (إنجليزي)" error={errors.title_en} hint="اختياري — يُستخدم العنوان العربي إن تُرك فارغاً.">
                            {input('title_en', { dir: 'ltr' })}
                        </Field>

                        <Field
                            label="رابط الإصدار"
                            error={errors.url}
                            hint="رابط ملف PDF من مكتبة الوسائط أو صفحة الإصدار؛ يفتحه زر «اطّلع على الإصدار»."
                            className="col-12"
                        >
                            {input('url', { dir: 'ltr', required: true, placeholder: 'https://… أو /storage/media/…' })}
                        </Field>

                        <div className="col-12">
                            <MediaField
                                label="صورة الغلاف"
                                previewUrl={data.cover_url || null}
                                error={errors.cover_url}
                                allowUpload={false}
                                onPick={(item) => setData('cover_url', item.url)}
                                onClear={() => setData('cover_url', '')}
                            />
                        </div>

                        <div className="col-12">
                            <label className="d-inline-flex align-items-center gap-2 mb-0">
                                <input
                                    type="checkbox"
                                    checked={data.is_published}
                                    onChange={(e) => setData('is_published', e.target.checked)}
                                />
                                منشور في الموقع
                            </label>
                        </div>
                    </div>
                </div>

                <div className="col-xl-4">
                    <div className="media-appearance-aside">
                        <p className="form-label mb-2">معاينة البطاقة</p>
                        <Preview data={data} types={types} />
                    </div>
                </div>

                <div className="col-12 d-flex gap-2">
                    <button type="submit" className="admin-btn admin-btn-primary" disabled={processing}>
                        <i className="ri-save-line" />
                        {submitLabel}
                    </button>
                    <Link href={route('admin.publications.index')} className="admin-btn admin-btn-ghost">
                        إلغاء
                    </Link>
                </div>
            </div>
        </form>
    );
}
