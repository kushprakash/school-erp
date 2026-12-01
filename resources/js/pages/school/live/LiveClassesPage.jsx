import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function LiveClassesPage() {
    return (
        <ErpCrudPage
            title="Schedule Live Class"
            subtitle="Schedule and join live virtual classrooms"
            endpoint="/api/school/lms/live-classes"
            columns={[
                { key: 'title', label: 'SESSION TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || 'All' },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || '—' },
                { key: 'start_time', label: 'SCHEDULED TIME' },
                { key: 'meeting_url', label: 'JOIN LINK', render: (r) => r.meeting_url ? <a href={r.meeting_url} target="_blank" rel="noreferrer" className="btn btn-sm btn-erp-cyan">Join</a> : '—' },
            ]}
            fields={[
                { name: 'title', label: 'LIVE CLASS TITLE', required: true, col: 'col-12' },
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes' },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects' },
                { name: 'start_time', label: 'START TIME', type: 'datetime-local' },
                { name: 'meeting_url', label: 'MEETING URL (Zoom/Meet/Jitsi)', required: true },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
