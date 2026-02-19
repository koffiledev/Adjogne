/**
 * Configuration par défaut du format d'impression des factures.
 * Stockée en localStorage sous la clé PRINT_FORMAT_STORAGE_KEY.
 */
export const PRINT_FORMAT_STORAGE_KEY = 'adjogne_print_format';

/** Clés des colonnes du tableau (ordre par défaut) */
export const TABLE_COLUMN_KEYS = ['product', 'quantity', 'unit_price', 'subtotal'];

/** Libellés des colonnes du tableau */
export const TABLE_COLUMN_LABELS = {
    product: 'Produit',
    quantity: 'Qté',
    unit_price: 'Prix unit.',
    subtotal: 'Sous-total',
};

/** Clés des blocs de la facture (ordre par défaut) */
export const SECTION_KEYS = ['header', 'client_sale_info', 'table', 'total', 'footer'];

/** Libellés des blocs */
export const SECTION_LABELS = {
    header: 'En-tête (titre, référence)',
    client_sale_info: 'Bloc Client & Vente',
    table: 'Tableau des articles',
    total: 'Total',
    footer: 'Pied de page',
};

export const defaultPrintFormat = () => ({
    /** Nom ou titre affiché en haut de la facture (ex: nom de la boutique) */
    companyName: '',
    /** Titre principal du document (ex: FACTURE, BON DE COMMANDE) */
    headerTitle: 'FACTURE',
    /** Texte du pied de page (ex: Merci pour votre achat !) */
    footerText: 'Merci pour votre achat !',
    /** Afficher la date de génération dans le pied de page */
    showGeneratedDate: true,
    /** Couleur d'accent (total, en-tête tableau) - hex sans # */
    accentColor: '10b981',
    /** Couleur du texte sur fond accent (en-tête tableau) - hex sans # */
    accentTextColor: 'fbbf24',
    /** Afficher le téléphone du client */
    showClientPhone: true,
    /** Afficher le N° client */
    showClientNumber: true,
    /** Taille de police: small | normal | large */
    fontSize: 'normal',
    /** Marges @page: narrow | normal | wide (en mm) */
    marginSize: 'normal',
    /** Ordre des colonnes du tableau (clés: product, quantity, unit_price, subtotal) */
    columnOrder: [...TABLE_COLUMN_KEYS],
    /** Ordre des blocs sur la facture (header, client_sale_info, table, total, footer) */
    sectionOrder: [...SECTION_KEYS],
});

/** Valeurs de marge en mm pour @page */
export const marginSizes = {
    narrow: '12mm',
    normal: '20mm',
    wide: '28mm',
};

/** Facteurs de taille de police (body base) */
export const fontSizes = {
    small: '13px',
    normal: '14px',
    large: '16px',
};
