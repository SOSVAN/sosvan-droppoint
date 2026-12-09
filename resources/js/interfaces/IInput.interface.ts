import type { InputDataTypes } from './enums/InputDataTypes.enum';

export interface IInput {
  key: string; // Used to bind with store
  name: string;
  dataType: InputDataTypes;
  placeholder?: string | null;
  value: any | null;
  validation: IInputValidation;
  isAdded?: boolean; // .../drop-point/parcel-delivery
  prefix?: string;
  maxLength?: number;
  disabled?: boolean; // Whether the input is disabled
}

export interface IInputValidation {
  state: boolean;
  message: string | null;
  rules: IInputValidationRule;
}

export interface IInputValidationRule {
  required?: { message: string };
  length?: { gt: number; message: string };
  email?: { message?: string };
  password?: { message?: string };
  confirmation_password?: { message?: string };
  phone?: { message?: string };
}
