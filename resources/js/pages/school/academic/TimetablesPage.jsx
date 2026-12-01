import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'].map((d) => ({ value: d, label: d }));

export default function TimetablesPage() {
    return (
        <ErpCrudPage
            title="Timetable Master"
            subtitle="Schedule class periods, subjects, teachers, and rooms"
            endpoint="/api/school/academic/timetables"
            columns={[
                { key: 'day_of_week', label: 'DAY', render: (r) => <span className="badge bg-light text-dark border">{r.day_of_week}</span> },
                { key: 'school_class', label: 'CLASS / SEC', render: (r) => <span className="fw-bold">{r.school_class?.name} - {r.section?.name}</span> },
                { key: 'period', label: 'PERIOD', render: (r) => r.period ? `${r.period.name} (${r.period.start_time}-${r.period.end_time})` : `#${r.period_id}` },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || '—' },
                { key: 'teacher', label: 'TEACHER', render: (r) => r.teacher?.name || '—' },
                { key: 'room_no', label: 'ROOM' },
            ]}
            fields={[
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
                { name: 'section_id', label: 'SECTION', type: 'select', optionsFrom: 'sections', filterBy: 'class_id', required: true },
                { name: 'day_of_week', label: 'DAY OF WEEK', type: 'select', options: DAYS, required: true },
                { name: 'period_id', label: 'PERIOD', type: 'select', optionsFrom: 'periods', optionLabelFn: (p) => `${p.name} (${p.start_time} - ${p.end_time})`, required: true },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects' },
                { name: 'teacher_id', label: 'TEACHER', type: 'select', optionsFrom: 'teachers' },
                { name: 'room_no', label: 'ROOM NO' },
            ]}
        />
    );
}
