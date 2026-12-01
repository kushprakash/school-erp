import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function BedsPage() {
    return (
        <ErpCrudPage
            title="Hostel Bed Master"
            subtitle="Manage individual beds inside hostel rooms"
            endpoint="/api/school/hostel/beds"
            columns={[
                { key: 'bed_number', label: 'BED NO', render: (r) => <span className="fw-bold">{r.bed_number}</span> },
                { key: 'room', label: 'ROOM', render: (r) => r.room?.room_number || `#${r.room_id}` },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-info-subtle text-info">{r.status || 'available'}</span> },
            ]}
            fields={[
                { name: 'room_id', label: 'ROOM', type: 'select', optionsFrom: 'rooms', optionLabel: 'room_number', required: true },
                { name: 'bed_number', label: 'BED NUMBER', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'available', options: [{ value: 'available', label: 'Available' }, { value: 'occupied', label: 'Occupied' }] },
            ]}
        />
    );
}
