var entityMap = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
    '/': '&#x2F;',
    '`': '&#x60;',
    '=': '&#x3D;'
  };
  
  function escapeHtml (string) {
    return String(string).replace(/[&<>"'`=\/]/g, function (s) {
      return entityMap[s];
    });
  }


$.validator.setDefaults({
    highlight: function(element) {
        $(element).closest('.form-group').find(".form-control:first").addClass('is-invalid');
        if($(element).next('.select2-container').length) {
            $(element).next('.select2-container').children('.selection').children('.select2-selection').children('.select2-selection__rendered').addClass('is-invalid');
        }
        if($(element).parent('.iti').length) {
            $('.iti__flag-container').css('height', '60%');
        }
    },
    unhighlight: function(element) {
        $(element).closest('.form-group').find(".form-control:first").removeClass('is-invalid');
        $(element).closest('.form-group').find(".form-control:first").addClass('is-valid');
        if($(element).next('.select2-container').length) {
            $(element).next('.select2-container').children('.selection').children('.select2-selection').children('.select2-selection__rendered').removeClass('is-invalid');
            $(element).next('.select2-container').children('.selection').children('.select2-selection').children('.select2-selection__rendered').addClass('is-valid');
        }
        if($(element).parent('.iti').length) {
            $('.iti__flag-container').css('height', '100%');
        }

    },
    errorElement: 'span',
    errorClass: 'invalid-feedback',
    errorPlacement: function(error, element) {
        if(element.parent('.input-group').length) {
            error.insertAfter(element.parent());
        } else if(element.next('.select2-container').length) {
            error.insertAfter(element.next('.select2-container'));
        } else {
            error.insertAfter(element);
        }
    }
});

function checkInternetConnection()
{
    if(hasInternet == false)
    {
        offlineMode();
        return; 
    } 
}


var _csrfToken = $('input[name="_csrfToken"]').val();

const currencyFormatter = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
})

function toastr(id, counter, message)
{
    $('#'+id).children('.in').children('.text').html(message);
    if(status)
    {
        toastbox(id, counter);
    } else {
        toastbox(id, counter);
    }
    
}


$('#home-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/';
});

$('#profile-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/players/profile';
});

$('#account-settings-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/players/account-settings';
});

$('#player-loading-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/index/player';
});

$('#pasaload-agent-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/pasaload-agents';
});

$('#creditcard-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/creditcard-players';
});

$('#credits-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/transactions/index';
});

$('#loyalty-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loyalty-transactions/index';
});

$('#agent-loading-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/index/agent';
});

$('#loading-players-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/load-players';
});

$('#loading-agents-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/loadings/load-agents';
});

$('#players-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/pages/my-players';
});

$('#bets-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/bets/index';
});

$('#rewards-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/rewards/index';
});

$('#terms-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/pages/terms-of-use';
});

$('#player-bets-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/pages/my-player-bets';
});

$('#withdrawal-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/withdrawals';
});

$('#faq-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/pages/faq';
});


$('#logout-link').on('click', function(){
    checkInternetConnection();
    window.location.href = '/players/logout';
});

localStorage.setItem('MobilekitDarkModeActive', 0 );

function googleTranslateElementInit() {
    new google.translate.TranslateElement({ pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false }, 'google_translate_element');
}




        var isoCountries = [
            { id: 'English', text: 'English', value: 'US'},
            { id: 'Chinese (Simplified)', text: 'Chinese (Simplified)', value: 'CN'},
            { id: 'Chinese (Traditional)', text: 'Chinese (Traditional)', value: 'TW'},
            { id: 'Indonesian', text: 'Indonesian', value: 'ID'},
            { id: 'Italian', text: 'Italian', value: 'IT'},
            { id: 'Japanese', text: 'Japanese', value: 'JP'},
            { id: 'Korean', text: 'Korean', value: 'KR'},
            { id: 'Malay', text: 'Malay', value: 'MY'},
            { id: 'Myanmar (Burmese)', text: 'Myanmar (Burmese)', value: 'MM'},
            { id: 'Nepali', text: 'Nepali', value: 'NE'},
            { id: 'Punjabi', text: 'Punjabi', value: 'PK'},
            { id: 'Russian', text: 'Russian', value: 'RU'},
            { id: 'Spanish', text: 'Spanish', value: 'ES'},
            { id: 'Filipino', text: 'Tagalog (Filipino)', value: 'PH'},
            { id: 'Thai', text: 'Thai', value: 'TH'},
            { id: 'Hindi', text: 'Hindi', value: 'IN'},
            { id: 'Vietnamese', text: 'Vietnamese', value: 'VN'},
            { id: 'Tamil', text: 'Tamil', value: 'LK'},
            // { id: 'BH', text: 'Bahrain', value: 'US'},
            // { id: 'BD', text: 'Bangladesh', value: 'US'},
            // { id: 'BB', text: 'Barbados', value: 'US'},
            // { id: 'BY', text: 'Belarus', value: 'US'},
            // { id: 'BE', text: 'Belgium', value: 'US'},
            // { id: 'BZ', text: 'Belize', value: 'US'},
            // { id: 'BJ', text: 'Benin', value: 'US'},
            // { id: 'BM', text: 'Bermuda', value: 'US'},
            // { id: 'BT', text: 'Bhutan', value: 'US'},
            // { id: 'BO', text: 'Bolivia', value: 'US'},
            // { id: 'BA', text: 'Bosnia And Herzegovina', value: 'US'},
            // { id: 'BW', text: 'Botswana', value: 'US'},
            // { id: 'BV', text: 'Bouvet Island', value: 'US'},
            // { id: 'BR', text: 'Brazil', value: 'US'},
            // { id: 'IO', text: 'British Indian Ocean Territory', value: 'US'},
            // { id: 'BN', text: 'Brunei Darussalam', value: 'US'},
            // { id: 'BG', text: 'Bulgaria', value: 'US'},
            // { id: 'BF', text: 'Burkina Faso', value: 'US'},
            // { id: 'BI', text: 'Burundi', value: 'US'},
            // { id: 'KH', text: 'Cambodia', value: 'US'},
            // { id: 'CM', text: 'Cameroon', value: 'US'},
            // { id: 'CA', text: 'Canada', value: 'US'},
            // { id: 'CV', text: 'Cape Verde', value: 'US'},
            // { id: 'KY', text: 'Cayman Islands', value: 'US'},
            // { id: 'Afrikaans', text: 'Afrikaans', value: 'CF'},
            // { id: 'TD', text: 'Chad', value: 'US'},
            // { id: 'CL', text: 'Chile', value: 'US'},
            // { id: 'CN', text: 'China', value: 'US'},
            // { id: 'CX', text: 'Christmas Island', value: 'US'},
            // { id: 'CC', text: 'Cocos (Keeling) Islands', value: 'US'},
            // { id: 'CO', text: 'Colombia', value: 'US'},
            // { id: 'KM', text: 'Comoros', value: 'US'},
            // { id: 'CG', text: 'Congo', value: 'US'},
            // { id: 'CD', text: 'Congo}, Democratic Republic', value: 'US'},
            // { id: 'CK', text: 'Cook Islands', value: 'US'},
            // { id: 'CR', text: 'Costa Rica', value: 'US'},
            // { id: 'CI', text: 'Cote D\'Ivoire', value: 'US'},
            // { id: 'HR', text: 'Croatia', value: 'US'},
            // { id: 'CU', text: 'Cuba', value: 'US'},
            // { id: 'CY', text: 'Cyprus', value: 'US'},
            // { id: 'CZ', text: 'Czech Republic', value: 'US'},
            // { id: 'DK', text: 'Denmark', value: 'US'},
            // { id: 'DJ', text: 'Djibouti', value: 'US'},
            // { id: 'DM', text: 'Dominica', value: 'US'},
            // { id: 'DO', text: 'Dominican Republic', value: 'US'},
            // { id: 'EC', text: 'Ecuador', value: 'US'},
            // { id: 'EG', text: 'Egypt', value: 'US'},
            // { id: 'SV', text: 'El Salvador', value: 'US'},
            // { id: 'GQ', text: 'Equatorial Guinea', value: 'US'},
            // { id: 'ER', text: 'Eritrea', value: 'US'},
            // { id: 'EE', text: 'Estonia', value: 'US'},
            // { id: 'ET', text: 'Ethiopia', value: 'US'},
            // { id: 'FK', text: 'Falkland Islands (Malvinas)', value: 'US'},
            // { id: 'FO', text: 'Faroe Islands', value: 'US'},
            // { id: 'FJ', text: 'Fiji', value: 'US'},
            // { id: 'FI', text: 'Finland', value: 'US'},
            // { id: 'FR', text: 'France', value: 'US'},
            // { id: 'GF', text: 'French Guiana', value: 'US'},
            // { id: 'PF', text: 'French Polynesia', value: 'US'},
            // { id: 'TF', text: 'French Southern Territories', value: 'US'},
            // { id: 'GA', text: 'Gabon', value: 'US'},
            // { id: 'GM', text: 'Gambia', value: 'US'},
            // { id: 'GE', text: 'Georgia', value: 'US'},
            // { id: 'DE', text: 'Germany', value: 'US'},
            // { id: 'GH', text: 'Ghana', value: 'US'},
            // { id: 'GI', text: 'Gibraltar', value: 'US'},
            // { id: 'GR', text: 'Greece', value: 'US'},
            // { id: 'GL', text: 'Greenland', value: 'US'},
            // { id: 'GD', text: 'Grenada', value: 'US'},
            // { id: 'GP', text: 'Guadeloupe', value: 'US'},
            // { id: 'GU', text: 'Guam', value: 'US'},
            // { id: 'GT', text: 'Guatemala', value: 'US'},
            // { id: 'GG', text: 'Guernsey', value: 'US'},
            // { id: 'GN', text: 'Guinea', value: 'US'},
            // { id: 'GW', text: 'Guinea-Bissau', value: 'US'},
            // { id: 'GY', text: 'Guyana', value: 'US'},
            // { id: 'HT', text: 'Haiti', value: 'US'},
            // { id: 'HM', text: 'Heard Island & Mcdonald Islands', value: 'US'},
            // { id: 'VA', text: 'Holy See (Vatican City State)', value: 'US'},
            // { id: 'HN', text: 'Honduras', value: 'US'},
            // { id: 'HK', text: 'Hong Kong', value: 'US'},
            // { id: 'HU', text: 'Hungary', value: 'US'},
            // { id: 'IS', text: 'Iceland', value: 'US'},
            // { id: 'IN', text: 'India', value: 'US'},
            // { id: 'ID', text: 'Indonesia', value: 'US'},
            // { id: 'IR', text: 'Iran}, Islamic Republic Of', value: 'US'},
            // { id: 'IQ', text: 'Iraq', value: 'US'},
            // { id: 'IE', text: 'Ireland', value: 'US'},
            // { id: 'IM', text: 'Isle Of Man', value: 'US'},
            // { id: 'IL', text: 'Israel', value: 'US'},
            // { id: 'IT', text: 'Italy', value: 'US'},
            // { id: 'JM', text: 'Jamaica', value: 'US'},
            // { id: 'JP', text: 'Japan', value: 'US'},
            // { id: 'JE', text: 'Jersey', value: 'US'},
            // { id: 'JO', text: 'Jordan', value: 'US'},
            // { id: 'KZ', text: 'Kazakhstan', value: 'US'},
            // { id: 'KE', text: 'Kenya', value: 'US'},
            // { id: 'KI', text: 'Kiribati', value: 'US'},
            // { id: 'KR', text: 'Korea', value: 'US'},
            // { id: 'KW', text: 'Kuwait', value: 'US'},
            // { id: 'KG', text: 'Kyrgyzstan', value: 'US'},
            // { id: 'LA', text: 'Lao People\'s Democratic Republic', value: 'US'},
            // { id: 'LV', text: 'Latvia', value: 'US'},
            // { id: 'LB', text: 'Lebanon', value: 'US'},
            // { id: 'LS', text: 'Lesotho', value: 'US'},
            // { id: 'LR', text: 'Liberia', value: 'US'},
            // { id: 'LY', text: 'Libyan Arab Jamahiriya', value: 'US'},
            // { id: 'LI', text: 'Liechtenstein', value: 'US'},
            // { id: 'LT', text: 'Lithuania', value: 'US'},
            // { id: 'LU', text: 'Luxembourg', value: 'US'},
            // { id: 'MO', text: 'Macao', value: 'US'},
            // { id: 'MK', text: 'Macedonia', value: 'US'},
            // { id: 'MG', text: 'Madagascar', value: 'US'},
            // { id: 'MW', text: 'Malawi', value: 'US'},
            // { id: 'MY', text: 'Malaysia', value: 'US'},
            // { id: 'MV', text: 'Maldives', value: 'US'},
            // { id: 'ML', text: 'Mali', value: 'US'},
            // { id: 'MT', text: 'Malta', value: 'US'},
            // { id: 'MH', text: 'Marshall Islands', value: 'US'},
            // { id: 'MQ', text: 'Martinique', value: 'US'},
            // { id: 'MR', text: 'Mauritania', value: 'US'},
            // { id: 'MU', text: 'Mauritius', value: 'US'},
            // { id: 'YT', text: 'Mayotte', value: 'US'},
            // { id: 'MX', text: 'Mexico', value: 'US'},
            // { id: 'FM', text: 'Micronesia}, Federated States Of', value: 'US'},
            // { id: 'MD', text: 'Moldova', value: 'US'},
            // { id: 'MC', text: 'Monaco', value: 'US'},
            // { id: 'MN', text: 'Mongolia', value: 'US'},
            // { id: 'ME', text: 'Montenegro', value: 'US'},
            // { id: 'MS', text: 'Montserrat', value: 'US'},
            // { id: 'MA', text: 'Morocco', value: 'US'},
            // { id: 'MZ', text: 'Mozambique', value: 'US'},
            // { id: 'MM', text: 'Myanmar', value: 'US'},
            // { id: 'NA', text: 'Namibia', value: 'US'},
            // { id: 'NR', text: 'Nauru', value: 'US'},
            // { id: 'NP', text: 'Nepal', value: 'US'},
            // { id: 'NL', text: 'Netherlands', value: 'US'},
            // { id: 'AN', text: 'Netherlands Antilles', value: 'US'},
            // { id: 'NC', text: 'New Caledonia', value: 'US'},
            // { id: 'NZ', text: 'New Zealand', value: 'US'},
            // { id: 'NI', text: 'Nicaragua', value: 'US'},
            // { id: 'NE', text: 'Niger', value: 'US'},
            // { id: 'NG', text: 'Nigeria', value: 'US'},
            // { id: 'NU', text: 'Niue', value: 'US'},
            // { id: 'NF', text: 'Norfolk Island', value: 'US'},
            // { id: 'MP', text: 'Northern Mariana Islands', value: 'US'},
            // { id: 'NO', text: 'Norway', value: 'US'},
            // { id: 'OM', text: 'Oman', value: 'US'},
            // { id: 'PK', text: 'Pakistan', value: 'US'},
            // { id: 'PW', text: 'Palau', value: 'US'},
            // { id: 'PS', text: 'Palestinian Territory}, Occupied', value: 'US'},
            // { id: 'PA', text: 'Panama', value: 'US'},
            // { id: 'PG', text: 'Papua New Guinea', value: 'US'},
            // { id: 'PY', text: 'Paraguay', value: 'US'},
            // { id: 'PE', text: 'Peru', value: 'US'},
            // { id: 'PH', text: 'Tagalog (Filipino)', value: 'Tagalog (Filipino)'},
            // { id: 'PN', text: 'Pitcairn', value: 'US'},
            // { id: 'PL', text: 'Poland', value: 'US'},
            // { id: 'PT', text: 'Portugal', value: 'US'},
            // { id: 'PR', text: 'Puerto Rico', value: 'US'},
            // { id: 'QA', text: 'Qatar', value: 'US'},
            // { id: 'RE', text: 'Reunion', value: 'US'},
            // { id: 'RO', text: 'Romania', value: 'US'},
            // { id: 'RU', text: 'Russian Federation', value: 'US'},
            // { id: 'RW', text: 'Rwanda', value: 'US'},
            // { id: 'BL', text: 'Saint Barthelemy', value: 'US'},
            // { id: 'SH', text: 'Saint Helena', value: 'US'},
            // { id: 'KN', text: 'Saint Kitts And Nevis', value: 'US'},
            // { id: 'LC', text: 'Saint Lucia', value: 'US'},
            // { id: 'MF', text: 'Saint Martin', value: 'US'},
            // { id: 'PM', text: 'Saint Pierre And Miquelon', value: 'US'},
            // { id: 'VC', text: 'Saint Vincent And Grenadines', value: 'US'},
            // { id: 'WS', text: 'Samoa', value: 'US'},
            // { id: 'SM', text: 'San Marino', value: 'US'},
            // { id: 'ST', text: 'Sao Tome And Principe', value: 'US'},
            // { id: 'SA', text: 'Saudi Arabia', value: 'US'},
            // { id: 'SN', text: 'Senegal', value: 'US'},
            // { id: 'RS', text: 'Serbia', value: 'US'},
            // { id: 'SC', text: 'Seychelles', value: 'US'},
            // { id: 'SL', text: 'Sierra Leone', value: 'US'},
            // { id: 'SG', text: 'Singapore', value: 'US'},
            // { id: 'SK', text: 'Slovakia', value: 'US'},
            // { id: 'SI', text: 'Slovenia', value: 'US'},
            // { id: 'SB', text: 'Solomon Islands', value: 'US'},
            // { id: 'SO', text: 'Somalia', value: 'US'},
            // { id: 'ZA', text: 'South Africa', value: 'US'},
            // { id: 'GS', text: 'South Georgia And Sandwich Isl.', value: 'US'},
            // { id: 'ES', text: 'Spain', value: 'US'},
            // { id: 'LK', text: 'Sri Lanka', value: 'US'},
            // { id: 'SD', text: 'Sudan', value: 'US'},
            // { id: 'SR', text: 'Suriname', value: 'US'},
            // { id: 'SJ', text: 'Svalbard And Jan Mayen', value: 'US'},
            // { id: 'SZ', text: 'Swaziland', value: 'US'},
            // { id: 'SE', text: 'Sweden', value: 'US'},
            // { id: 'CH', text: 'Switzerland', value: 'US'},
            // { id: 'SY', text: 'Syrian Arab Republic', value: 'US'},
            // { id: 'TW', text: 'Taiwan', value: 'US'},
            // { id: 'TJ', text: 'Tajikistan', value: 'US'},
            // { id: 'TZ', text: 'Tanzania', value: 'US'},
            // { id: 'TH', text: 'Thailand', value: 'US'},
            // { id: 'TL', text: 'Timor-Leste', value: 'US'},
            // { id: 'TG', text: 'Togo', value: 'US'},
            // { id: 'TK', text: 'Tokelau', value: 'US'},
            // { id: 'TO', text: 'Tonga', value: 'US'},
            // { id: 'TT', text: 'Trinidad And Tobago', value: 'US'},
            // { id: 'TN', text: 'Tunisia', value: 'US'},
            // { id: 'TR', text: 'Turkey', value: 'US'},
            // { id: 'TM', text: 'Turkmenistan', value: 'US'},
            // { id: 'TC', text: 'Turks And Caicos Islands', value: 'US'},
            // { id: 'TV', text: 'Tuvalu', value: 'US'},
            // { id: 'UG', text: 'Uganda', value: 'US'},
            // { id: 'UA', text: 'Ukraine', value: 'US'},
            // { id: 'AE', text: 'United Arab Emirates', value: 'US'},
            // { id: 'English', text: 'United Kingdom', value: 'GB'},
            // { id: 'English', text: 'English', value: 'US'},
            // { id: 'UM', text: 'United States Outlying Islands', value: 'UM'},
            // { id: 'UY', text: 'Uruguay', value: 'US'},
            // { id: 'UZ', text: 'Uzbekistan', value: 'US'},
            // { id: 'VU', text: 'Vanuatu', value: 'US'},
            // { id: 'VE', text: 'Venezuela', value: 'US'},
            // { id: 'VN', text: 'Viet Nam', value: 'US'},
            // { id: 'VG', text: 'Virgin Islands}, British', value: 'US'},
            // { id: 'VI', text: 'Virgin Islands}, U.S.', value: 'US'},
            // { id: 'WF', text: 'Wallis And Futuna', value: 'US'},
            // { id: 'EH', text: 'Western Sahara', value: 'US'},
            // { id: 'YE', text: 'Yemen', value: 'US'},
            // { id: 'ZM', text: 'Zambia', value: 'US'},
            // { id: 'ZW', text: 'Zimbabwe', value: 'US'}
        ];
        
        function formatCountry (country) {
          if (!country.id) { return country.text; }
          var $country = $(
            '<span class="flag-icon flag-icon-'+ country.value.toLowerCase() +' flag-icon-squared"></span>' +
            '<span class="flag-text notranslate">'+ country.text+"</span>"
          );
          return $country;
        };
        
        // //Assuming you have a select element with name country
        // // e.g. <select name="name"></select>
        
        $(".selectpicker").select2({
            placeholder: "Select a country",
            templateResult: formatCountry,
            data: isoCountries
        });
        
        
function translateLanguage(lang) {
    googleTranslateElementInit();
    var $frame = $('.goog-te-menu-frame:first');
    if (!$frame.length) {
        alert("Error: Could not find Google translate frame.");
        return false;
    }
    //console.log(lang)
    var g = $frame.contents().find('.goog-te-menu2-item span.text:contains(' + lang + ')').get(0).click();
    return false;
}

// $(function(){
//     $('.selectpicker').selectpicker();
// });


function dialog(type, message)
{
    if(type == 'success')
    {
        $('#dialog-message-success').html(message);
        $('#DialogSuccess').modal('show');
    }
    if(type == 'error')
    {
        $('#dialog-message-danger').html(message);
        $('#DialogDanger').modal('show');
    }
}

function runSpinner(btn, text)
{
    btn.prop('disabled', true);
    btn.html('<i class="fas fa-spinner fa-spin"></i> '+text);
}

function successSpinner(btn, text)
{
    btn.prop('disabled', true);
    btn.html('<i class="far fa-check-circle"></i> '+text);
}

function stopSpinner(btn, text)
{
    btn.prop('disabled', false);
    btn.html(text);
}