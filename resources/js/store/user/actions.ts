import { ActionContext, ActionPayload, ActionTree } from 'vuex';
import { UserState } from './types';
import { RootState } from '../types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import { AxiosResponse } from 'axios';
import { useRouter } from 'vue-router';

export const actions: ActionTree<UserState, RootState> = {
  // register
  async register(context: ActionContext<UserState, RootState>, { data, translate }): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(apiEndpoint.register(), data);
      if (response.status === 200) {
        handleRequestSuccess(translate('successful_registration_verify_email'));
        context.commit('SET_BUTTON_LOADING', false);
        return response.data;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      if (error.response?.data?.errors?.phone) {
        handleRequestError({ response: { data: { message: translate('phone_already_taken') } } });
      } else if (error.response?.data?.errors?.email) {
        handleRequestError({ response: { data: { message: translate('email_already_taken') } } });
      } else if (error.response?.data?.errors?.personal_code) {
        handleRequestError({ response: { data: { message: translate('personal_code_must_11_digits') } } });
      } else if (error.response?.data?.errors?.car_number) {
        handleRequestError({ response: { data: { message: translate('vehicle_number_cannot_have_more_than_10_characters	') } } });
      } else {
        handleRequestError(error);
      }
    }
  },
  //login
  async login(context: ActionContext<UserState, RootState>, { data, translate }): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(apiEndpoint.login(), data);
      if (response.status === 200) {
        context.commit('SET_USER', response.data.data);
        context.commit('SET_USER_AUTH', true);
        context.commit('SET_TOKEN', response.data.data.token);

        if('script' in response.data.data) {
            const scriptElement = document.createElement('script');
            scriptElement.src = response.data.data.script;
            document.body.appendChild(scriptElement);
        }
        handleRequestSuccess(translate('login_successful'));
        context.commit('SET_BUTTON_LOADING', false);

        return response.data.data;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      // Išvalyti token ir auth state po nesėkmingo login
      context.commit('SET_TOKEN', null);
      context.commit('SET_USER_AUTH', false);
      
      if (error.response?.data?.message === 'Unauthorized') {
        handleRequestError({ response: { data: { message: translate('wrong_password') } } });
      } else {
        handleRequestError({ response: { data: { message: translate('invalid_email') } } });
      }
      
      // Re-throw error kad component galėtų jį pagauti
      throw error;
    }
  },
  //logout
  async logout(context: ActionContext<UserState, RootState>): Promise<string[]> {
    const userRoles = [...context.state.roles];
    try {
      // Try to logout with current token, but don't fail if token is invalid
      const response: AxiosResponse = await apiService.post(apiEndpoint.logout());
      if (response.status === 200) {
        await context.dispatch('clearRootUser');
      }
    } catch (error) {
      // Don't show error for logout - just clear the state
      console.log('Logout request failed, clearing state anyway');
      await context.dispatch('clearRootUser');
    }
    return userRoles;
  },
  async refreshUserData(context: ActionContext<UserState, RootState>) {
    const response: AxiosResponse = await apiService.get(apiEndpoint.getMe());
    if (response.status === 200) {
      context.commit('UPDATE_USER_PROFILE', response.data.data);
    }
  },
  //user type
  setUserType(context: ActionContext<UserState, RootState>, data) {
    context.commit('SET_USER_TYPE', data);
  },
  //update user
  async updateUser(
    context: ActionContext<UserState, RootState>,
    { payload, translate, userId },
  ): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const config =
        payload instanceof FormData
          ? {
              headers: {
                'Content-Type': 'multipart/form-data',
              },
            }
          : {};

      const response: AxiosResponse = await apiService.post(
        apiEndpoint.updateUser(String(userId)),
        payload,
        config,
      );
      if (response.status === 200) {
        await context.dispatch('refreshUserData');
        context.commit('SET_BUTTON_LOADING', false);
        handleRequestSuccess(translate('your_profile_has_been_updated'));
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },
  //delete user
  async deleteUser(context: ActionContext<UserState, RootState>, translate): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const userID = context.rootState.user.id;
      const response: AxiosResponse = await apiService.delete(apiEndpoint.deleteUser(userID));
      if (response.status === 200) {
        context.commit('SET_BUTTON_LOADING', false);
        handleRequestSuccess(translate('account_deleted'));
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },

  //set unauthorized user
  async setUnauthorizedUser(
    context: ActionContext<UserState, RootState>,
    type: boolean,
  ): Promise<void> {
    context.commit('SET_UNAUTHORIZED_USER', type);
  },

  // sendPasswordResetLink
  async sendPasswordResetLink(
    context: ActionContext<UserState, RootState>,
    { data, translate },
  ): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.sendPasswordResetLink(),
        data,
      );
      if (response.status === 200) {
        context.commit('SET_BUTTON_LOADING', false);
        handleRequestSuccess(translate('successful_sendpasswordResetLink_verify_email'));
        return response.data;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      if (error.response && error.response.data && error.response.data.error) {
        handleRequestError({
          response: { data: { error: translate('email_not_found_in_database') } },
        });
      } else {
        handleRequestError(translate('something_is_wrong'));
      }
      throw error;
    }
  },
  async resetPassword(
    context: ActionContext<UserState, RootState>,
    { data, translate },
  ): Promise<void> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(apiEndpoint.resetPassword(), data);
      if (response.status === 200) {
        context.commit('SET_BUTTON_LOADING', false);
        handleRequestSuccess(translate('successful_reset_password'));
        return response.data;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },
  // business sender register
  async businessSenderRegister(context: ActionContext<UserState, RootState>, { data, translate }): Promise<any> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post('/business-sender/register', data);
      if (response.status === 200) {
        handleRequestSuccess(translate('business_account_created_successfully'));
        context.commit('SET_BUTTON_LOADING', false);
        return response.data;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      // Don't show toast for validation errors - let the form handle them
      if (!error.response?.data?.errors) {
        handleRequestError(error);
      }
      throw error;
    }
  },
  
  // business sender login
  async businessSenderLogin(context: ActionContext<UserState, RootState>, { data, translate }): Promise<any> {
    try {
      context.commit('SET_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post('/business-sender/login', data);
      
      if (response.status === 200) {
        const userData = response.data.data;
        
        // Store user data
        context.commit('SET_USER', userData);
        context.commit('SET_USER_AUTH', true);
        context.commit('SET_TOKEN', userData.token);
        
        console.log('Business login successful, token saved:', userData.token ? 'Yes' : 'No');
        
        handleRequestSuccess(translate('login_successful'));
        context.commit('SET_BUTTON_LOADING', false);
        
        return userData;
      }
    } catch (error) {
      context.commit('SET_BUTTON_LOADING', false);
      // Išvalyti token ir auth state po nesėkmingo login
      context.commit('SET_TOKEN', null);
      context.commit('SET_USER_AUTH', false);
      
      // Don't show toast for login errors - let the form handle them
      console.error('Business login failed:', error);
      throw error;
    }
  },
};
