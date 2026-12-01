import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function GatePassesPage() {
    return (
        <ErpCrudPage
            title="Gate Pass"
            subtitle="Issue and track student/staff/visitor gate passes"
            endpoint="/api/school/front-office/gate-passes"
            columns={[
                { key: 'name', label: 'NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'type', label: 'USER TYPE', render: (r) => <span className="badge bg-light text-dark border">{r.type || 'Student'}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'reason', label: 'PURPOSE / REASON' },
                { key: 'date', label: 'DATE' },
                { key: 'out_time', label: 'OUT TIME' },
            ]}
            fields={[
                { name: 'name', label: 'NAME', required: true },
                { name: 'user_type', label: 'USER TYPE', type: 'select', defaultValue: 'Student', options: [{ value: 'Student', label: 'Student' }, { value: 'Staff', label: 'Staff' }, { value: 'Visitor', label: 'Visitor' }] },
                { name: 'phone', label: 'PHONE' },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'time', label: 'OUT TIME', type: 'time' },
                { name: 'purpose', label: 'PURPOSE / REASON', required: true },
                { name: 'note', label: 'NOTE', type: 'textarea', col: 'col-12' },
            ]}
            mapEditItem={(item) => ({
                name: item.name || '',
                user_type: item.type || 'Student',
                phone: item.phone || '',
                date: item.date || '',
                time: item.out_time || '',
                purpose: item.reason || '',
                note: item.note || '',
            })}
        />
    );
}

