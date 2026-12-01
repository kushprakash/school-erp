import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelAllocationsPage() {
    return (
        <ErpCrudPage
            title="Hostel Student Allocation"
            subtitle="Assign students to hostels, rooms, and beds"
            endpoint="/api/school/hostel/allocations"
            columns={[
                { key: 'student', label: 'STUDENT', render: (r) => <span className="fw-bold">{r.student?.name || `#${r.student_id}`}</span> },
                { key: 'hostel', label: 'HOSTEL', render: (r) => r.hostel?.name || '—' },
                { key: 'room', label: 'ROOM', render: (r) => r.room?.room_number || '—' },
                { key: 'bed', label: 'BED', render: (r) => r.bed?.bed_number || '—' },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'hostel_id', label: 'HOSTEL', type: 'select', optionsFrom: 'hostels', required: true },
                { name: 'room_id', label: 'ROOM', type: 'select', optionsFrom: 'rooms', optionLabel: 'room_number', filterBy: 'hostel_id' },
                { name: 'bed_id', label: 'BED', type: 'select', optionsFrom: 'beds', optionLabel: 'bed_number', filterBy: 'room_id' },
            ]}
        />
    );
}
