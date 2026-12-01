import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function QuestionBankPage() {
    return (
        <ErpCrudPage
            title="CBT Question Bank"
            subtitle="Manage MCQ and descriptive questions for online tests"
            endpoint="/api/school/lms/question-bank"
            columns={[
                { key: 'question_text', label: 'QUESTION', render: (r) => <span className="fw-semibold">{r.question_text?.slice(0, 80)}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || '—' },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || '—' },
                { key: 'correct_option', label: 'ANSWER', render: (r) => <span className="badge bg-success-subtle text-success">{r.correct_option || '—'}</span> },
                { key: 'marks', label: 'MARKS' },
            ]}
            fields={[
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes' },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects' },
                { name: 'question_text', label: 'QUESTION TEXT', type: 'textarea', required: true, col: 'col-12' },
                { name: 'option_a', label: 'OPTION A', required: true },
                { name: 'option_b', label: 'OPTION B', required: true },
                { name: 'option_c', label: 'OPTION C' },
                { name: 'option_d', label: 'OPTION D' },
                { name: 'correct_option', label: 'CORRECT OPTION', type: 'select', defaultValue: 'A', options: [{ value: 'A', label: 'Option A' }, { value: 'B', label: 'Option B' }, { value: 'C', label: 'Option C' }, { value: 'D', label: 'Option D' }] },
                { name: 'marks', label: 'MARKS', type: 'number', defaultValue: '1' },
            ]}
        />
    );
}
