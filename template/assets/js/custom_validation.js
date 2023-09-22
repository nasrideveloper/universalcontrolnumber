$.validator.addMethod(
  "phoneWithCountryCode",
  function (value, element) {
    var regex = /^\+[0-9]{1,3}[-. ]?[0-9]+$/;
    return this.optional(element) || regex.test(value);
  },
  "Please enter a valid phone number with a country code (e.g., +255)."
);

$.validator.addMethod(
  "lettersOnly",
  function (value, element) {
    var regex = /^[A-Za-z\s]+$/;
    return this.optional(element) || regex.test(value.replace("'", ""));
  },
  "Please enter a valid name containing only letters."
);

$.validator.addMethod(
  "alphanumericWithSlashAndHyphen",
  function (value, element) {
      var regex = /^[A-Za-z0-9/-]+$/;
      return this.optional(element) || regex.test(value);
  },
  "Please enter a valid input containing only letters, digits, '/', or '-'."
);

$.validator.addMethod(
  "alphanumericWithcomma",
  function (value, element) {
      var regex = /^[A-Za-z0-9-., ]+$/;
      return this.optional(element) || regex.test(value);
  },
  "Please enter a valid input containing only letters or digits"
);


$.validator.addMethod(
  "validURL",
  function (value, element) {
    var urlPattern = /^(https?:\/\/)?([\w\d]+\.)?[\w\d]+\.\w{2,}(\/.*)?$/i;
    return this.optional(element) || urlPattern.test(value);
  },
  "Please enter a valid website URL (e.g., shulesoft.africa.com)."
);

var offensiveWords = [
  "fuck",
  "sex",
  "nigga",
  "mpenzi",
  "fara",
  "bitch",
  "shit",
  "cunt",
  "asshole",
  "motherfucker",
  "whore",
  "pussy",
  "slut",
  "cocksucker",
  "retard",
  "penis",
  "vagina",
  "jizz",
  "dammit",
  "hate",
];

var notAcceptedValues = ["{", "}", "#", "$", "%", "&", "*", "+"];

$.validator.addMethod(
  "validPartnerInterest",
  function (value, element) {
    var inputValue = value.toLowerCase();
    for (var i = 0; i < offensiveWords.length; i++) {
      if (inputValue.indexOf(offensiveWords[i].toLowerCase()) !== -1) {
        return false;
      }
    }
    for (var j = 0; j < notAcceptedValues.length; j++) {
      if (inputValue.indexOf(notAcceptedValues[j].toLowerCase()) !== -1) {
        return false;
      }
    }
    return true;
  },
  "Please enter a your text area without offensive words or not accepted values."
);


$("#register").validate({
  rules: {
    name: {
      required: true,
      maxlength: 50,
      lettersOnly: true,
    },

    email: {
      required: true,
      email: true,
      maxlength: 50,
    },
    phone: {
      required: true,
      minlength: 10,
      maxlength: 14,
      phoneWithCountryCode: true,
    },
    partner_areas: {
      required: true,
      maxlength: 100,
      validPartnerInterest: true,
    },
    webstite: {
      required: true,
      validURL: true,
    },
  },
  messages: {
    name: {
      required: "Full name is required",
      maxlength: "Full name cannot be more than 50 characters",
      lettersOnly: "Please enter a valid name containing only letters.",
    },
    webstite: {
      required: "Website name is required",
      validURL:
        "Please enter a valid website URL (e.g., shulesoft.africa.com).",
    },
    email: {
      required: "Email is required",
      email: "Email must be a valid email address",
      maxlength: "Email cannot be more than 50 characters",
    },
    phone: {
      required: "Phone number is required",
      minlength: "Phone number must be of 10 digits",
    },
    country_id: {
      required: "Please select country ",
    },

    partner_areas: {
      required: "Please explain your key areas of partnership ",
      validPartnerInterest:
        "Please enter a valid partner interest (not offensive or not accepted).",
    },
  },
});

$("#contact-form").validate({
    rules: {
      name: {
        required: true,
        maxlength: 50,
        lettersOnly: true,
      },
  
      email: {
        required: true,
        email: true,
        maxlength: 50,
      },
      phone: {
        required: true,
        minlength: 10,
        maxlength: 14,
        phoneWithCountryCode: true,
      },
      message: {
        required: true,
        maxlength: 100,
        validPartnerInterest: true,
      },
      
    },
    messages: {
      name: {
        required: "Full name is required",
        maxlength: "Full name cannot be more than 50 characters",
        lettersOnly: "Please enter a valid name containing only letters.",
      },
      email: {
        required: "Email is required",
        email: "Email must be a valid email address",
        maxlength: "Email cannot be more than 50 characters",
      },
      phone: {
        required: "Phone number is required",
        minlength: "Phone number must be of 10 digits",
      },
      message: {
        required: "Please input your message ",
        validPartnerInterest:
          "Please enter a valid message (not offensive or not accepted).",
      },
    },
  });


 
  
      $('#join-now-request-form').validate({
          rules: {
              country_id: {
                  required: true,
              },
              multiple_school: {
                  required: true,
              },
              'school_id[]': {
                  required: true,
              },
              'registration_number[]': {
                  required: true,
                  alphanumericWithSlashAndHyphen: true,
              },
              'foreign_school[]': {
                alphanumericWithcomma: true,
                validPartnerInterest: true,
              },
              'estimated_students[]': {
                  required: true,
                  digits: true,
                  max: 20000,
              },
              'email[]': {
                  required: true,
                  email: true,
              },
              title: {
                  required: true,
              },
              name: {
                  required: true,
                  maxlength: 50,
                  lettersOnly: true,
                  validPartnerInterest: true,
              },
              phone: {
                required: true,
                minlength: 10,
                maxlength: 14,
                phoneWithCountryCode: true,
              },
              'bank_accounts[]': {
                  required: true,
              },
              foreign_bank_accounts: {
                alphanumericWithcomma: true,
              },
              // internet_banking: {
              //     required: true,
              // },
              note: {
                required: true,
                maxlength: 100,
                validPartnerInterest: true,
              },
              accept: {
                  required: true,
              },
              username: {
                  required: true,
              },
          },
          messages: {
              country_id: {
                  required: "Please select your country of residence.",
              },
              multiple_school: {
                  required: "Please select whether you are associated with multiple schools or educational institutions.",
              },
              'school_id[]': {
                  required: "Please select your school for onboarding.",
              },
              'registration_number[]': {
                  required: "Please enter the school's registration number.",
                  alphanumericWithSlashAndHyphen: "Please enter a valid school registration number",
              },
              'estimated_students[]': {
                  required: "Please enter the average number of students.",
                  digits: "Please enter a valid number.",
                  max: "Please enter a valid total number of students",
              },
              'email[]': {
                  required: "Please enter a valid email address.",
                  email: "Please enter a valid email address.",
              },
              title: {
                  required: "Please select a designation.",
              },
              name: {
                  required: "Please enter the contact person's full name.",
                  maxlength: "Full name cannot be more than 50 characters",
                  lettersOnly: "Please enter a valid name containing only letters.",
              },
              phone: {
                required: "Phone number is required",
                minlength: "Phone number must be of 10 digits",          
              },
              'bank_accounts[]': {
                  required: "Please select at least one bank.",
              },
              // internet_banking: {
              //     required: "Please select whether the school has internet banking facility.",
              // },
              note: {
                  required: "Please provide a reason for joining ShuleSoft.",
                  validPartnerInterest:
                  "Please provide valid reasons (not offensive or not accepted).",
              },
              accept: {
                  required: "You must accept the Terms and Conditions.",
              },
              username: {
                  required: "Please enter a valid school username.",
              },
          },
          submitHandler: function (form) {
              form.submit();
          }
      });


      $('#add_school').validate({
        rules: {
          school_name : {
                required: true,
                alphanumericWithcomma: true,
                validPartnerInterest: true,
            },
            registration_number: {
                required: true,
                alphanumericWithSlashAndHyphen: true,
            },
            level: {
              required: true,
            },
            location: {
                required: true,
            },
            ownership: {
                required: true,
            },
            estimated_students: {
              required: true,
              digits: true,
              max: 20000,
          },
          title: {
              required: true,
          },
          name: {
              required: true,
              maxlength: 50,
              lettersOnly: true,
              validPartnerInterest: true,
          },
          phone: {
            required: true,
            minlength: 10,
            maxlength: 14,
            phoneWithCountryCode: true,
          },
          'bank_accounts[]': {
              required: true,
          },
          note: {
            required: true,
            maxlength: 100,
            validPartnerInterest: true,
          },
          accept: {
              required: true,
          },
          username: {
              required: true,
          },
        },
        messages: {
          school_name : {
                required: "Please enter your school for onboarding.",
                validPartnerInterest: "Please provide valid reasons (not offensive or not accepted).",
            },
            registration_number : {
                required: "Please enter the school's registration number.",
                alphanumericWithSlashAndHyphen: "Please enter a valid school registration number",
            },
            level: {
                required: "Please select your school level",
            },
            location: {
                required: "Please enter your location",
            },
            ownership: {
                required: "Please select your school's ownership",
            },
            estimated_students: {
              required: "Please enter the average number of students.",
              digits: "Please enter a valid number.",
              max: "Please enter a valid total number of students",
          },
          title: {
              required: "Please select a designation.",
          },
          name: {
              required: "Please enter the contact person's full name.",
              maxlength: "Full name cannot be more than 50 characters",
              lettersOnly: "Please enter a valid name containing only letters.",
          },
          phone: {
            required: "Phone number is required",
            minlength: "Phone number must be of 10 digits",          
          },
          'bank_accounts[]': {
              required: "Please select at least one bank.",
          },
          note: {
              required: "Please provide a reason for joining ShuleSoft.",
              validPartnerInterest:
              "Please provide valid reasons (not offensive or not accepted).",
          },
          accept: {
              required: "You must accept the Terms and Conditions.",
          },
          username: {
              required: "Please enter a valid school username.",
          },
        },
        submitHandler: function (form) {
            form.submit();
        }
    });
  
