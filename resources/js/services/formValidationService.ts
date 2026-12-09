import { IInput } from '../interfaces/IInput.interface';
import { InputDataTypes } from '../interfaces/enums/InputDataTypes.enum';

export default class FormValidationService {
  private static emailRegex = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
  private static passwordRegex = /^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9]{1}).*$/;
  private static phoneRegex = /^\+\d{1,3}\d{4,14}$/;


  static validate(inputs: IInput[]): boolean {
    let isValidForm = true;

    for (const input of inputs) {
      let isValid = true;

      // Reset
      input.validation.state = true;
      input.validation.message = null;

      // Loop all proved rules
      for (const ruleProp of Object.getOwnPropertyNames(input.validation.rules)) {
        //@ts-ignore
        const rule = input.validation.rules[ruleProp];

        switch (ruleProp) {
          case 'required':
            switch (input.dataType) {
              case InputDataTypes.TEXT:
                isValid = input.value !== null && input.value.length > 0;
                break;
              case InputDataTypes.NUMBER:
                isValid = input.value !== null && input.value.toString().length > 0;
                break;
              case InputDataTypes.TEL:
                isValid = input.value !== null && input.value.toString().length > 0;
                break;
              case InputDataTypes.CHECKBOX:
                isValid = !!input.value;
                break;
              case InputDataTypes.PASSWORD:
                isValid = !!input.value;
                break;
            }
            if (!isValid) {
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;

          case 'email':
            if (!input.value) {
              break;
            }

            if (!input.value.match(FormValidationService.emailRegex)) {
              isValid = false;
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;

          case 'length':
            if (!input.value) {
              break;
            }

            if (rule.gt && input.value.length < rule.gt) {
              isValid = false;
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;
          case 'phone': {
            if (!input.value) {
              break;
            }

            if (!input.value.match(FormValidationService.phoneRegex)) {
              isValid = false;
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;
          }

          case 'password':
            if (!input.value) {
              break;
            }

            if (!input.value.match(FormValidationService.passwordRegex)) {
              isValid = false;
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;

          case 'confirmation_password':
            if (!input.value) {
              break;
            }

            let pass = inputs.find((input) => input.name == 'password');
            //@ts-ignore
            if (input.value != pass.value) {
              isValid = false;
              input.validation.state = false;
              input.validation.message = rule.message;
            }
            break;
        }

        if (!isValid) {
          isValidForm = false;
        }
      }
    }
    return isValidForm;
  }
}
