<style>
    .mst-page {
        color: #334155;
        min-width: 0;
    }

    .mst-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }

    .mst-heading p {
        color: #8291a3;
        font-size: 13px;
    }

    .mst-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 0;
        border-radius: 7px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .mst-primary {
        background: #2563eb;
        color: white;
    }

    .mst-primary:hover {
        background: #1d4ed8;
    }

    .mst-secondary {
        background: #eef2f7;
        color: #334155;
    }

    .mst-danger {
        background: #fff1f2;
        color: #be123c;
    }

    .mst-panel {
        overflow: hidden;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .mst-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .mst-search {
        display: flex;
        flex: 1;
        flex-wrap: wrap;
        gap: 9px;
        min-width: 0;
    }

    .mst-search input {
        flex: 1;
        width: 260px;
        max-width: 100%;
        min-width: 0;
        min-height: 39px;
        padding: 9px 11px;
        border: 1px solid #dce3ec;
        border-radius: 6px;
        font: inherit;
        font-size: 12px;
    }

    .mst-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .mst-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .mst-table th {
        padding: 13px;
        background: #f8fafc;
        color: #718096;
        font-size: 10px;
        white-space: nowrap;
    }

    .mst-table th a {
        color: inherit;
        text-decoration: none;
    }

    .mst-table th a:hover {
        color: #2563eb;
    }

    .mst-table td {
        padding: 12px 13px;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
        white-space: nowrap;
    }

    .mst-table tbody tr:hover {
        background: #f8fbff;
    }

    .mst-code {
        color: #64748b;
        font-size: 11px;
    }

    .mst-name {
        font-weight: 600;
    }

    .mst-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .mst-actions form {
        margin: 0;
    }

    .mst-alert {
        margin-bottom: 16px;
        padding: 12px 15px;
        border-radius: 7px;
        font-size: 12px;
    }

    .mst-success {
        color: #166534;
        background: #dcfce7;
    }

    .mst-empty {
        padding: 45px 15px;
        color: #8291a3;
        text-align: center;
    }

    .mst-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px;
        border-top: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 12px;
    }

    .mst-pagination-links {
        display: flex;
        gap: 7px;
    }

    .mst-pagination-links a,
    .mst-pagination-links span {
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #334155;
        text-decoration: none;
    }

    .mst-pagination-links .disabled {
        opacity: .4;
    }

    /* FORM */

    .mst-form-panel {
        max-width: 1000px;
        margin: 0 auto;
        padding: 24px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .mst-form-description {
        margin-bottom: 22px;
        color: #8291a3;
        font-size: 13px;
    }

    .mst-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .mst-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .mst-field.full {
        grid-column: 1 / -1;
    }

    .mst-field label {
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .mst-field input,
    .mst-field textarea {
        width: 100%;
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        background: white;
        color: #334155;
        font: inherit;
        font-size: 13px;
    }

    .mst-field input:focus,
    .mst-field textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .mst-field textarea {
        resize: vertical;
        min-height: 90px;
    }

    .mst-field-error {
        color: #dc2626;
        font-size: 11px;
    }

    .mst-field-hint {
        color: #8291a3;
        font-size: 11px;
    }

    .mst-form-alert {
        padding: 12px 14px;
        margin-bottom: 18px;
        background: #fee2e2;
        color: #991b1b;
        border-radius: 7px;
        font-size: 12px;
    }

    .mst-form-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
        margin-top: 8px;
    }

    .mst-form-actions button,
    .mst-form-actions a {
        border: 0;
        border-radius: 7px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .mst-save-btn {
        background: #2563eb;
        color: white;
    }

    .mst-back-btn {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 768px) {

        .mst-toolbar,
        .mst-search {
            flex-direction: column;
        }

        .mst-search input {
            width: 100%;
        }

        .mst-search .mst-btn {
            width: 100%;
        }

        .mst-heading {
            align-items: stretch;
        }

        .mst-heading .mst-btn {
            width: 100%;
        }

        .mst-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 600px) {
        .mst-form-panel {
            padding: 17px;
        }

        .mst-form-grid {
            grid-template-columns: 1fr;
        }

        .mst-field.full,
        .mst-form-actions {
            grid-column: 1;
        }

        .mst-form-actions {
            flex-direction: column-reverse;
        }

        .mst-form-actions button,
        .mst-form-actions a {
            width: 100%;
            text-align: center;
        }
    }
</style>
