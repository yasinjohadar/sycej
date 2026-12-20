import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import PublicationForm, { publicationFormData } from '@/Components/Admin/PublicationForm';
import { Link, useForm } from '@inertiajs/react';

export default function Edit({ publication, types }) {
    const { data, setData, put, processing, errors } = useForm(publicationFormData(publication));

    return (
        <AdminUiPage
            title="تعديل إصدار"
            subtitle={publication.title_ar}
            actions={
                <Link href={route('admin.publications.index')} className="admin-btn admin-btn-ghost">
                    <i className="ri-arrow-right-line" />
                    العودة للقائمة
                </Link>
            }
        >
            <AdminPanel title="بيانات الإصدار" icon="ri-book-open-line">
                <PublicationForm
                    data={data}
                    setData={setData}
                    errors={errors}
                    processing={processing}
                    types={types}
                    submitLabel="حفظ التعديلات"
                    onSubmit={(e) => {
                        e.preventDefault();
                        put(route('admin.publications.update', publication.id));
                    }}
                />
            </AdminPanel>
        </AdminUiPage>
    );
}
