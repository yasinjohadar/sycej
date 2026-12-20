import AdminUiPage, { AdminPanel } from '@/Components/Admin/AdminUiPage';
import InitiativeForm, { initiativeFormData } from '@/Components/Admin/InitiativeForm';
import { Link, useForm } from '@inertiajs/react';

export default function Edit({ initiative, statuses }) {
    const { data, setData, put, processing, errors } = useForm(initiativeFormData(initiative));

    return (
        <AdminUiPage
            title="تعديل مبادرة"
            subtitle={initiative.title_ar}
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
                    submitLabel="حفظ التعديلات"
                    onSubmit={(e) => {
                        e.preventDefault();
                        put(route('admin.initiatives.update', initiative.id));
                    }}
                />
            </AdminPanel>
        </AdminUiPage>
    );
}
