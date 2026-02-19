/**
 * Composable pour imprimer une vente avec le rendu facture.
 * Utilise le format personnalisable (usePrintFormat / localStorage).
 */
import {
    PRINT_FORMAT_STORAGE_KEY,
    defaultPrintFormat,
    marginSizes,
    fontSizes,
    TABLE_COLUMN_KEYS,
    TABLE_COLUMN_LABELS,
    SECTION_KEYS,
} from '../config/printFormat';

function normalizeColumnOrder(columnOrder) {
    if (!Array.isArray(columnOrder) || columnOrder.length === 0) return [...TABLE_COLUMN_KEYS];
    const set = new Set(columnOrder);
    const ordered = columnOrder.filter((k) => TABLE_COLUMN_KEYS.includes(k));
    TABLE_COLUMN_KEYS.forEach((k) => { if (!set.has(k)) ordered.push(k); });
    return ordered;
}

function normalizeSectionOrder(sectionOrder) {
    if (!Array.isArray(sectionOrder) || sectionOrder.length === 0) return [...SECTION_KEYS];
    const set = new Set(sectionOrder);
    const ordered = sectionOrder.filter((k) => SECTION_KEYS.includes(k));
    SECTION_KEYS.forEach((k) => { if (!set.has(k)) ordered.push(k); });
    return ordered;
}

function loadPrintFormat() {
    try {
        const raw = localStorage.getItem(PRINT_FORMAT_STORAGE_KEY);
        if (!raw) return defaultPrintFormat();
        const parsed = JSON.parse(raw);
        const fmt = { ...defaultPrintFormat(), ...parsed };
        fmt.columnOrder = normalizeColumnOrder(fmt.columnOrder);
        fmt.sectionOrder = normalizeSectionOrder(fmt.sectionOrder);
        return fmt;
    } catch {
        return defaultPrintFormat();
    }
}

function escapeHtml(text) {
    if (text == null) return '';
    const s = String(text);
    return s
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function formatPrice(price) {
    const value = Number(price);
    if (value !== value) return '0 F CFA';
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'XOF',
        minimumFractionDigits: 0,
    }).format(value);
}

function getSaleTotal(sale) {
    if (!sale?.items?.length) return 0;
    return sale.items.reduce((sum, item) => {
        const subtotal = item.subtotal ?? (Number(item.quantity) || 0) * (Number(item.unit_price) || 0);
        return sum + (Number(subtotal) || 0);
    }, 0);
}

/**
 * Génère et ouvre la fenêtre d'impression avec le rendu facture.
 * @param {Object} sale - Objet vente avec items, client, reference, created_at
 * @returns {boolean} false si la vente n'a pas d'articles, true sinon
 */
export function usePrintSale() {
    const printSale = (sale) => {
        if (!sale?.items?.length) {
            return false;
        }

        const fmt = loadPrintFormat();
        const marginMm = marginSizes[fmt.marginSize] || marginSizes.normal;
        const bodyFontSize = fontSizes[fmt.fontSize] || fontSizes.normal;
        const accentColor = fmt.accentColor ? '#' + fmt.accentColor.replace(/^#/, '') : '#10b981';
        const accentTextColor = fmt.accentTextColor ? '#' + fmt.accentTextColor.replace(/^#/, '') : '#fbbf24';

        const client = sale.client;
        const reference = sale.reference || 'Vente';
        const saleDate = sale.created_at;
        const saleItems = sale.items;
        const total = getSaleTotal(sale);

        const columnOrder = fmt.columnOrder;
        const sectionOrder = fmt.sectionOrder;

        const clientPhoneLine = fmt.showClientPhone ? `<p>Téléphone: ${escapeHtml(client?.phone || 'N/A')}</p>` : '';
        const clientNumberLine = (fmt.showClientNumber && client?.client_number) ? `<p>N° Client: ${escapeHtml(client.client_number)}</p>` : '';
        const footerGenerated = fmt.showGeneratedDate
            ? `<p>Document généré le ${new Date().toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</p>`
            : '';

        const getCellAlign = (colKey) => {
            if (colKey === 'quantity') return 'center';
            if (colKey === 'product') return 'left';
            return 'right';
        };

        const headerBlock = `
            <div class="header">
                ${fmt.companyName ? `<p class="company-name">${escapeHtml(fmt.companyName)}</p>` : ''}
                <h1>${escapeHtml(fmt.headerTitle || 'FACTURE')}</h1>
                <p style="margin-top: 10px; font-size: 14px;">Référence: ${escapeHtml(reference || 'N/A')}</p>
            </div>`;

        const clientSaleBlock = `
            <div class="info-section">
                <div class="info-box">
                    <h3>Informations Client</h3>
                    <p><strong>Nom:</strong> ${escapeHtml(client?.name || 'N/A')}</p>
                    ${clientPhoneLine}
                    ${clientNumberLine}
                </div>
                <div class="info-box" style="text-align: right;">
                    <h3>Informations Vente</h3>
                    <p><strong>Date:</strong> ${formatDate(saleDate)}</p>
                    <p><strong>Référence:</strong> ${escapeHtml(reference || 'N/A')}</p>
                </div>
            </div>`;

        const tableHeaders = columnOrder.map((colKey) => {
            const align = getCellAlign(colKey);
            const label = TABLE_COLUMN_LABELS[colKey] || colKey;
            return `<th style="text-align: ${align}">${escapeHtml(label)}</th>`;
        }).join('');

        const tableRows = saleItems.map((item) => {
            const subtotalVal = item.subtotal ?? (Number(item.quantity) || 0) * (Number(item.unit_price) || 0);
            const cells = {
                product: escapeHtml(item.product?.name || 'N/A'),
                quantity: String(item.quantity),
                unit_price: formatPrice(item.unit_price || 0),
                subtotal: formatPrice(subtotalVal),
            };
            const rowCells = columnOrder.map((colKey) => {
                const align = getCellAlign(colKey);
                return `<td style="text-align: ${align}">${cells[colKey]}</td>`;
            }).join('');
            return `<tr>${rowCells}</tr>`;
        }).join('');

        const tableBlock = `
            <table>
                <thead>
                    <tr>${tableHeaders}</tr>
                </thead>
                <tbody>
                    ${tableRows}
                </tbody>
            </table>`;

        const totalBlock = `
            <div class="total-section">
                <div class="total-line">
                    <span class="total-label">TOTAL:</span>
                    <span class="total-amount">${formatPrice(total)}</span>
                </div>
            </div>`;

        const footerBlock = `
            <div class="footer">
                <p>${escapeHtml(fmt.footerText || 'Merci pour votre achat !')}</p>
                ${footerGenerated}
            </div>`;

        const blocks = {
            header: headerBlock,
            client_sale_info: clientSaleBlock,
            table: tableBlock,
            total: totalBlock,
            footer: footerBlock,
        };

        const bodyContent = sectionOrder.map((key) => blocks[key] || '').join('\n            ');

        const printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>${escapeHtml(fmt.headerTitle || 'Facture')} - ${escapeHtml(reference || 'Vente')}</title>
            <style>
                @media print {
                    @page {
                        margin: ${marginMm};
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                }
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    max-width: 800px;
                    margin: 0 auto;
                    font-size: ${bodyFontSize};
                }
                .header {
                    text-align: center;
                    border-bottom: 3px solid #000;
                    padding-bottom: 20px;
                    margin-bottom: 30px;
                }
                .header .company-name {
                    font-size: 1.1em;
                    color: #333;
                    margin-bottom: 8px;
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                    font-weight: bold;
                }
                .info-section {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 30px;
                }
                .info-box {
                    flex: 1;
                }
                .info-box h3 {
                    margin: 0 0 10px 0;
                    font-size: 14px;
                    color: #666;
                    text-transform: uppercase;
                }
                .info-box p {
                    margin: 5px 0;
                    font-size: inherit;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px;
                }
                th {
                    background-color: #000;
                    color: ${accentTextColor};
                    padding: 12px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #000;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #ddd;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                .total-section {
                    text-align: right;
                    margin-top: 20px;
                }
                .total-line {
                    display: flex;
                    justify-content: flex-end;
                    margin: 10px 0;
                    font-size: 16px;
                }
                .total-label {
                    font-weight: bold;
                    margin-right: 20px;
                    width: 150px;
                }
                .total-amount {
                    font-weight: bold;
                    font-size: 20px;
                    color: ${accentColor};
                }
                .footer {
                    margin-top: 50px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                    border-top: 2px solid #ddd;
                    padding-top: 20px;
                }
            </style>
        </head>
        <body>
            ${bodyContent}
        </body>
        </html>
    `;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(printContent);
        printWindow.document.close();

        printWindow.onload = () => {
            setTimeout(() => {
                printWindow.print();
            }, 250);
        };

        return true;
    };

    return { printSale };
}
