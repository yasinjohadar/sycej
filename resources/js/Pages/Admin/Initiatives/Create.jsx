import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import InitiativeForm, { emptyInitiative } from '@/Components/Admin/InitiativeForm';
import { Link, useForm } from '@inertiajs/react';

export default function Create({ statuses }) {
    const { data, setData, post, processing, errors } = useForm(emptyInitiative());

    return (
        <AdminUiPage
            title="إضافة مبادرة"
            subtitle="تظهر في قسم البرامج والمبادرات بعد اعتمادها ونشرها"
            actions={
                <Link href={route('admin.initiatives.index')} className="admin-btn admin-btn-ghost">
                    <i className="ri-arrow-right-line" />
                    العودة للقائمة
                </Link>
            }
        >
            <AdminPanel title="بيانات المبادرة" icon="ri-seedling-line">
                <InitiativeForm
                    data={data}
                    setData={setData}
                    errors={errors}
                    processing={processing}
                    statuses={statuses}
                    submitLabel="حفظ المبادرة"
                    onSubmit={(e) => {
                        e.preventDefault();
                        post(route('admin.initiatives.store'));
                    }}
                />
            </AdminPanel>
        </AdminUiPage>
    );
}
