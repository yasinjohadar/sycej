import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import PublicationForm, { emptyPublication } from '@/Components/Admin/PublicationForm';
import { Link, useForm } from '@inertiajs/react';

export default function Create({ types }) {
    const { data, setData, post, processing, errors } = useForm(emptyPublication());

    return (
        <AdminUiPage
            title="إضافة إصدار"
            subtitle="يظهر في قسم المعرفة والإصدارات على الصفحة الرئيسية"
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
                    submitLabel="حفظ الإصدار"
                    onSubmit={(e) => {
                        e.preventDefault();
                        post(route('admin.publications.store'));
                    }}
                />
            </AdminPanel>
        </AdminUiPage>
    );
}
