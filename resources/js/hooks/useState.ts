import { readonly, ref } from 'vue';

export function useState(initialState: any) {
  const state = ref(initialState);
  const setState = (newState: any) => {
    state.value = newState;
  };

  return [readonly(state), setState];
}

//https://markus.oberlehner.net/blog/usestate-and-usereducer-with-the-vue-3-composition-api/
