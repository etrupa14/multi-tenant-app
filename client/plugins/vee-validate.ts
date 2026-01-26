import { defineRule, configure } from 'vee-validate'
import { required, email, min, min_value, max, numeric } from '@vee-validate/rules'

export default defineNuxtPlugin(() => {
  // Define validation rules
  defineRule('required', required)
  defineRule('email', email)
  defineRule('min', min)
  defineRule('min_value', min_value)
  defineRule('max', max)
  defineRule('numeric', numeric)

  // Configure VeeValidate
  configure({
    generateMessage: (context) => {
      const messages: Record<string, string> = {
        required: `${context.field} is required`,
        email: `${context.field} must be a valid email`,
        min: `${context.field} must be at least ${context.rule?.params} characters`,
        min_value: `${context.field} must be at least ${context.rule?.params}`,
        max: `${context.field} must not exceed ${context.rule?.params} characters`,
        numeric: `${context.field} must be a number`,
      }

      return messages[context.rule?.name as string] || `${context.field} is invalid`
    },
  })
})
