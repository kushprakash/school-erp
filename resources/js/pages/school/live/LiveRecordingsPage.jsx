import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function LiveRecordingsPage() {
    return (
        <ErpCrudPage
            title="Live Class Recordings"
            subtitle="Manage recorded live sessions for student replay"
            endpoint="/api/school/lms/live-recordings"
            columns={[
                { key: 'title', label: 'RECORDING TITLE', render: (r) => <span className="fw-bold">{r.title || r.live_class?.title || `#${r.id}`}</span> },
                { key: 'recording_url', label: 'VIDEO LINK', render: (r) => r.recording_url ? <a href={r.recording_url} target="_blank" rel="noreferrer">Watch Recording</a> : '—' },
                { key: 'duration', label: 'DURATION' },
            ]}
            fields={[
                { name: 'live_class_id', label: 'LIVE CLASS', type: 'select', optionsFrom: 'live_classes', optionLabel: 'title' },
                { name: 'title', label: 'RECORDING TITLE', required: true },
                { name: 'recording_url', label: 'RECORDING URL', required: true, col: 'col-12' },
                { name: 'duration', label: 'DURATION (e.g. 45 mins)' },
            ]}
        />
    );
}

