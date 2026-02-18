/**
 * Mapping indicatif → nom du pays (français)
 * Indicatifs à 1 chiffre, puis 2, puis 3 (Afrique, etc.)
 */
const COUNTRY_BY_CODE = {
    '1': 'États-Unis / Canada',
    '7': 'Russie / Kazakhstan',
    '20': 'Égypte',
    '212': 'Maroc',
    '213': 'Algérie',
    '216': 'Tunisie',
    '218': 'Libye',
    '220': 'Gambie',
    '221': 'Sénégal',
    '222': 'Mauritanie',
    '223': 'Mali',
    '224': 'Guinée',
    '225': 'Côte d\'Ivoire',
    '226': 'Burkina Faso',
    '227': 'Niger',
    '228': 'Togo',
    '229': 'Bénin',
    '230': 'Maurice',
    '231': 'Liberia',
    '232': 'Sierra Leone',
    '233': 'Ghana',
    '234': 'Nigeria',
    '235': 'Tchad',
    '236': 'République centrafricaine',
    '237': 'Cameroun',
    '238': 'Cap-Vert',
    '239': 'São Tomé-et-Príncipe',
    '240': 'Guinée équatoriale',
    '241': 'Gabon',
    '242': 'Congo',
    '243': 'RD Congo',
    '244': 'Angola',
    '245': 'Guinée-Bissau',
    '246': 'Diego Garcia',
    '248': 'Seychelles',
    '249': 'Soudan',
    '250': 'Rwanda',
    '251': 'Éthiopie',
    '252': 'Somalie',
    '253': 'Djibouti',
    '254': 'Kenya',
    '255': 'Tanzanie',
    '256': 'Ouganda',
    '257': 'Burundi',
    '258': 'Mozambique',
    '260': 'Zambie',
    '261': 'Madagascar',
    '262': 'La Réunion / Mayotte',
    '263': 'Zimbabwe',
    '264': 'Namibie',
    '265': 'Malawi',
    '266': 'Lesotho',
    '267': 'Botswana',
    '268': 'Eswatini',
    '269': 'Comores',
    '27': 'Afrique du Sud',
    '290': 'Sainte-Hélène',
    '291': 'Érythrée',
    '297': 'Aruba',
    '298': 'Îles Féroé',
    '299': 'Groenland',
    '30': 'Grèce',
    '31': 'Pays-Bas',
    '32': 'Belgique',
    '33': 'France',
    '34': 'Espagne',
    '36': 'Hongrie',
    '39': 'Italie',
    '40': 'Roumanie',
    '41': 'Suisse',
    '43': 'Autriche',
    '44': 'Royaume-Uni',
    '45': 'Danemark',
    '46': 'Suède',
    '47': 'Norvège',
    '48': 'Pologne',
    '49': 'Allemagne',
    '51': 'Pérou',
    '52': 'Mexique',
    '53': 'Cuba',
    '54': 'Argentine',
    '55': 'Brésil',
    '56': 'Chili',
    '57': 'Colombie',
    '58': 'Venezuela',
    '60': 'Malaisie',
    '61': 'Australie',
    '62': 'Indonésie',
    '63': 'Philippines',
    '64': 'Nouvelle-Zélande',
    '65': 'Singapour',
    '66': 'Thaïlande',
    '81': 'Japon',
    '82': 'Corée du Sud',
    '84': 'Vietnam',
    '86': 'Chine',
    '90': 'Turquie',
    '91': 'Inde',
    '92': 'Pakistan',
    '93': 'Afghanistan',
    '94': 'Sri Lanka',
    '95': 'Myanmar',
    '98': 'Iran',
    '211': 'Soudan du Sud',
    '350': 'Gibraltar',
    '351': 'Portugal',
    '352': 'Luxembourg',
    '353': 'Irlande',
    '354': 'Islande',
    '355': 'Albanie',
    '356': 'Malte',
    '357': 'Chypre',
    '358': 'Finlande',
    '359': 'Bulgarie',
    '370': 'Lituanie',
    '371': 'Lettonie',
    '372': 'Estonie',
    '373': 'Moldavie',
    '374': 'Arménie',
    '375': 'Biélorussie',
    '376': 'Andorre',
    '377': 'Monaco',
    '378': 'Saint-Marin',
    '380': 'Ukraine',
    '381': 'Serbie',
    '382': 'Monténégro',
    '383': 'Kosovo',
    '385': 'Croatie',
    '386': 'Slovénie',
    '387': 'Bosnie-Herzégovine',
    '389': 'Macédoine du Nord',
    '420': 'République tchèque',
    '421': 'Slovaquie',
    '423': 'Liechtenstein',
    '500': 'Îles Malouines',
    '501': 'Belize',
    '502': 'Guatemala',
    '503': 'Salvador',
    '504': 'Honduras',
    '505': 'Nicaragua',
    '506': 'Costa Rica',
    '507': 'Panama',
    '508': 'Saint-Pierre-et-Miquelon',
    '509': 'Haïti',
    '590': 'Guadeloupe',
    '591': 'Bolivie',
    '592': 'Guyana',
    '593': 'Équateur',
    '594': 'Guyane française',
    '595': 'Paraguay',
    '596': 'Martinique',
    '597': 'Suriname',
    '598': 'Uruguay',
    '599': 'Curaçao',
    '670': 'Timor oriental',
    '672': 'Antarctique',
    '673': 'Brunei',
    '674': 'Nauru',
    '675': 'Papouasie-Nouvelle-Guinée',
    '676': 'Tonga',
    '677': 'Îles Salomon',
    '678': 'Vanuatu',
    '679': 'Fidji',
    '680': 'Palaos',
    '681': 'Wallis-et-Futuna',
    '682': 'Îles Cook',
    '683': 'Niue',
    '685': 'Samoa',
    '686': 'Kiribati',
    '687': 'Nouvelle-Calédonie',
    '688': 'Tuvalu',
    '689': 'Polynésie française',
    '690': 'Tokelau',
    '691': 'Micronésie',
    '692': 'Îles Marshall',
    '850': 'Corée du Nord',
    '852': 'Hong Kong',
    '853': 'Macao',
    '855': 'Cambodge',
    '856': 'Laos',
    '880': 'Bangladesh',
    '886': 'Taïwan',
    '960': 'Maldives',
    '961': 'Liban',
    '962': 'Jordanie',
    '963': 'Syrie',
    '964': 'Irak',
    '965': 'Koweït',
    '966': 'Arabie saoudite',
    '967': 'Yémen',
    '968': 'Oman',
    '970': 'Palestine',
    '971': 'Émirats arabes unis',
    '972': 'Israël',
    '973': 'Bahreïn',
    '974': 'Qatar',
    '975': 'Bhoutan',
    '976': 'Mongolie',
    '977': 'Népal',
    '992': 'Tadjikistan',
    '993': 'Turkménistan',
    '994': 'Azerbaïdjan',
    '995': 'Géorgie',
    '996': 'Kirghizistan',
    '998': 'Ouzbékistan',
};

/**
 * Retourne le nom du pays à partir du numéro (indicatif détecté)
 * @param {string} phone - Numéro formaté (ex: "+33 6 12..." ou "+228 70...")
 * @returns {string} - Nom du pays ou chaîne vide si indicatif inconnu / incomplet
 */
export function getCountryFromPhone(phone) {
    if (!phone) return '';
    const digits = phone.replace(/\D/g, '');
    if (digits.length === 0) return '';

    // Essayer d'abord les indicatifs à 3 chiffres (ex: 228, 237)
    if (digits.length >= 3) {
        const code3 = digits.substring(0, 3);
        if (COUNTRY_BY_CODE[code3]) return COUNTRY_BY_CODE[code3];
    }
    // Indicatifs à 2 chiffres
    if (digits.length >= 2) {
        const code2 = digits.substring(0, 2);
        if (COUNTRY_BY_CODE[code2]) return COUNTRY_BY_CODE[code2];
    }
    // Indicatifs à 1 chiffre (1, 7)
    if (digits.length >= 1) {
        const code1 = digits.substring(0, 1);
        if (COUNTRY_BY_CODE[code1]) return COUNTRY_BY_CODE[code1];
    }
    return '';
}

/**
 * Formatage du numéro de téléphone avec n'importe quel indicatif pays (+1, +33, +228, etc.)
 * @param {import('vue').Ref} formRef - Ref de l'objet contenant le champ phone (ex: form, clientForm)
 * @param {string} field - Nom du champ (ex: 'phone')
 * @returns {{ formatPhone: (event: Event) => void }}
 */
export function usePhoneFormat(formRef, field = 'phone') {
    const formatPhone = (event) => {
        let value = event.target.value;
        const digits = value.replace(/\D/g, '');

        if (digits.length === 0) {
            formRef.value[field] = '';
            return;
        }

        // Toujours préfixer par + pour format international
        let formatted = '+' + digits;

        // Longueur du préfixe pays : 1 (ex: USA +1, Russie +7), 3 (ex: Togo +228, Cameroun +237), sinon 2 (ex: France +33)
        const firstDigit = digits[0];
        const firstGroupLen =
            firstDigit === '1' || firstDigit === '7' ? 1
                : firstDigit === '2' && digits.length >= 3 ? 3
                : 2;

        const countryCode = digits.substring(0, firstGroupLen);
        const rest = digits.substring(firstGroupLen);
        formatted = '+' + countryCode;
        for (let i = 0; i < rest.length; i += 2) {
            formatted += ' ' + rest.substring(i, i + 2);
        }
        formRef.value[field] = formatted.trim();
    };

    return { formatPhone };
}

/**
 * Retourne les chiffres seuls du numéro (sans + ni espaces) pour wa.me ou API
 * @param {string} phone - Numéro formaté (ex: "+33 6 12 34 56 78")
 * @returns {string} - Chiffres uniquement (ex: "33612345678")
 */
export function getPhoneDigits(phone) {
    if (!phone) return '';
    return phone.replace(/\D/g, '');
}
