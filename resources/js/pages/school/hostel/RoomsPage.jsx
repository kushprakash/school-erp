import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function RoomsPage() {
    return (
        <ErpCrudPage
            title="Hostel Room Master"
            subtitle="Manage hostel rooms and bed capacities"
            endpoint="/api/school/hostel/rooms"
            columns={[
                { key: 'room_number', label: 'ROOM NO', render: (r) => <span className="fw-bold">{r.room_number}</span> },
                { key: 'hostel', label: 'HOSTEL', render: (r) => r.hostel?.name || `#${r.hostel_id}` },
                { key: 'room_type', label: 'TYPE' },
                { key: 'no_of_bed', label: 'BEDS' },
                { key: 'cost_per_bed', label: 'COST / BED', render: (r) => `₹${r.cost_per_bed || 0}` },
            ]}
            fields={[
                { name: 'hostel_id', label: 'HOSTEL', type: 'select', optionsFrom: 'hostels', required: true },
                { name: 'room_number', label: 'ROOM NUMBER', required: true },
                { name: 'room_type', label: 'ROOM TYPE', type: 'select', defaultValue: 'AC', options: [{ value: 'AC', label: 'AC' }, { value: 'Non-AC', label: 'Non-AC' }] },
                { name: 'no_of_bed', label: 'NO OF BEDS', type: 'number', defaultValue: '2' },
                { name: 'cost_per_bed', label: 'COST PER BED (₹)', type: 'number', step: '0.01' },
            ]}
        />
    );
}
