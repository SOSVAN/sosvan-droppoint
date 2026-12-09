<script lang='ts'>
import { defineComponent, ref, onMounted, computed } from 'vue';
import { useStore } from 'vuex';
import faqService, { FaqSection, FaqItem, FaqTranslations } from '../../services/faqService';

export default defineComponent({
    name: 'FaqPage',
    setup() {
        const store = useStore();
        const activeQuestion = ref<string | null>(null);
        const faqSections = ref<FaqSection[]>([]);
        const isLoading = ref(false);
        const error = ref<string | null>(null);

        // Gauti dabartinę kalbą iš store
        const currentLocale = computed(() => store.state.locale || 'lt');

        // Helper funkcija vertime
        const getTranslation = (translations: FaqTranslations): string => {
            return translations[currentLocale.value] || translations.lt || '';
        };

        const toggleQuestion = (sectionId: number, itemId: number) => {
            const questionKey = `${sectionId}-${itemId}`;
            if (activeQuestion.value === questionKey) {
                activeQuestion.value = null;
            } else {
                activeQuestion.value = questionKey;
            }
        };

        const loadFaqData = async () => {
            try {
                isLoading.value = true;
                error.value = null;
                const response = await faqService.getAllFaq();
                
                if (response.success) {
                    faqSections.value = response.data as FaqSection[];
                }
            } catch (err) {
                console.error('Error loading FAQ:', err);
                error.value = 'error_loading_faq';
            } finally {
                isLoading.value = false;
            }
        };

        onMounted(() => {
            loadFaqData();
        });

        return {
            faqSections,
            activeQuestion,
            toggleQuestion,
            isLoading,
            error,
            currentLocale,
            getTranslation
        };
    }
});
</script>

<template>
    <div class="faq-page-wrapper">
        <div class="faq-main-container">
            <div class="faq-content-box">
                <!-- Header -->
                <div class="faq-page-header">
                    <h1 class="faq-main-title">{{ $t('faq_title') }}</h1>
                    <p class="faq-description">{{ $t('faq_subtitle') }}</p>
                </div>
                
                <!-- Loading state -->
                <div v-if="isLoading" class="faq-loading-container">
                    <div class="faq-spinner"></div>
                </div>

                <!-- Error state -->
                <div v-else-if="error" class="faq-error-container">
                    <p class="faq-error-text">{{ $t(error) }}</p>
                    <button @click="loadFaqData" class="faq-retry-button">
                        {{ $t('retry') }}
                    </button>
                </div>

                <!-- FAQ Sections -->
                <div v-else-if="faqSections.length > 0" class="faq-sections-list">
                    <div 
                        v-for="section in faqSections" 
                        :key="section.id"
                        class="faq-single-section"
                    >
                        <!-- Section Title -->
                        <h2 class="faq-section-heading">{{ getTranslation(section.name) }}</h2>

                        <!-- Section Items -->
                        <div class="faq-questions-container">
                            <div 
                                v-for="item in section.items" 
                                :key="item.id"
                                class="faq-question-card"
                                :class="{ 'faq-question-card--open': activeQuestion === `${section.id}-${item.id}` }"
                            >
                                <div 
                                    class="faq-question-clickable" 
                                    @click="toggleQuestion(section.id, item.id)"
                                >
                                    <span class="faq-question-title">{{ getTranslation(item.name) }}</span>
                                    <span class="faq-toggle-icon">+</span>
                                </div>
                                <div class="faq-answer-container">
                                    <div class="faq-answer-text" v-html="getTranslation(item.description)"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-else class="faq-empty-container">
                    <p class="faq-empty-text">{{ $t('no_faq_items') }}</p>
                </div>
                
                <!-- Back button -->
                <div class="faq-navigation">
                    <router-link to="/" class="faq-back-button">
                        {{ $t('back_to_home') }}
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<style lang='scss' scoped>
@import '../../../sass/variables';

.faq-page-wrapper {
    min-height: 100vh;
    padding: 2rem 1rem;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    
    @media screen and (max-width: 768px) {
        padding: 1rem 0.5rem;
    }
}

.faq-main-container {
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
}

.faq-content-box {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    padding: 3rem 2.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    
    @media screen and (max-width: 768px) {
        padding: 2rem 1.5rem;
        border-radius: 15px;
    }
    
    @media screen and (max-width: 480px) {
        padding: 1.5rem 1rem;
        border-radius: 12px;
    }
}

.faq-page-header {
    text-align: center;
    margin-bottom: 3rem;
    
    @media screen and (max-width: 768px) {
        margin-bottom: 2rem;
    }
}

.faq-main-title {
    font-family: $font-family-barlow;
    font-weight: 700;
    font-size: 2.5rem;
    line-height: 1.2;
    color: #2d3748;
    margin-bottom: 1rem;
    
    @media screen and (max-width: 768px) {
        font-size: 2rem;
    }
    
    @media screen and (max-width: 480px) {
        font-size: 1.5rem;
    }
}

.faq-description {
    font-family: $font-family-barlow;
    font-weight: 400;
    font-size: 1.1rem;
    line-height: 1.5;
    color: #4a5568;
    margin: 0;
    
    @media screen and (max-width: 768px) {
        font-size: 1rem;
    }
}

.faq-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid #e2e8f0;
    border-top-color: #dc3545;
    border-radius: 50%;
    animation: faq-spin 1s linear infinite;
    margin: 2rem auto;
}

@keyframes faq-spin {
    to {
        transform: rotate(360deg);
    }
}

.faq-loading-container {
    text-align: center;
    padding: 3rem 0;
}

.faq-error-container {
    text-align: center;
    padding: 2rem;
    background: rgba(248, 113, 113, 0.1);
    border-radius: 12px;
    margin-bottom: 2rem;
}

.faq-error-text {
    font-family: $font-family-barlow;
    font-weight: 500;
    font-size: 1rem;
    color: #dc2626;
    margin-bottom: 1rem;
}

.faq-retry-button {
    background: #dc3545;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-family: $font-family-barlow;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
    
    &:hover {
        background: darken(#dc3545, 10%);
    }
}

.faq-empty-container {
    text-align: center;
    padding: 3rem 0;
}

.faq-empty-text {
    font-family: $font-family-barlow;
    font-weight: 400;
    font-size: 1.1rem;
    color: #6b7280;
}

.faq-sections-list {
    margin-bottom: 3rem;
}

.faq-single-section {
    margin-bottom: 3rem;
    
    &:last-child {
        margin-bottom: 0;
    }
}

.faq-section-heading {
    font-family: $font-family-barlow;
    font-weight: 600;
    font-size: 1.5rem;
    line-height: 1.3;
    color: #2d3748;
    margin-bottom: 1.5rem;
    text-align: center;
    position: relative;
    
    &:after {
        content: '';
        position: absolute;
        bottom: -0.5rem;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: #dc3545;
        border-radius: 2px;
    }
    
    @media screen and (max-width: 768px) {
        font-size: 1.3rem;
        margin-bottom: 1.2rem;
    }
}

.faq-questions-container {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.faq-question-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 0, 0, 0.05);
    
    &:hover {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-1px);
    }
    
    &--open {
        .faq-question-clickable {
            background: rgba(220, 53, 69, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            
            .faq-toggle-icon {
                transform: rotate(45deg);
                color: #dc3545;
            }
        }
        
        .faq-answer-container {
            max-height: none;
            opacity: 1;
        }
    }
}

.faq-question-clickable {
    padding: 1.25rem 1.5rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease;
    
    &:hover {
        background: rgba(0, 0, 0, 0.02);
    }
    
    @media screen and (max-width: 768px) {
        padding: 1rem 1.2rem;
    }
}

.faq-question-title {
    font-family: $font-family-barlow;
    font-weight: 500;
    font-size: 1rem;
    line-height: 1.4;
    color: #2d3748;
    flex: 1;
    margin-right: 1rem;
}

.faq-toggle-icon {
    font-size: 1.5rem;
    font-weight: 300;
    color: #6b7280;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.faq-answer-container {
    max-height: 0;
    overflow: hidden;
    transition: opacity 0.3s ease;
    opacity: 0;
    background: #ffffff;
}

.faq-answer-text {
    padding: 1.5rem;
    
    @media screen and (max-width: 768px) {
        padding: 1.2rem;
    }
    
    p {
        font-family: $font-family-barlow;
        font-weight: 400;
        font-size: 0.95rem;
        line-height: 1.6;
        color: #4a5568;
        margin: 0 0 1rem 0;
        
        &:last-child {
            margin-bottom: 0;
        }
    }
    
    a {
        color: #dc3545;
        text-decoration: none;
        
        &:hover {
            text-decoration: underline;
        }
    }
}

.faq-navigation {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.faq-back-button {
    display: inline-block;
    background: #dc3545;
    color: white;
    padding: 0.875rem 2rem;
    border-radius: 10px;
    text-decoration: none;
    font-family: $font-family-barlow;
    font-weight: 500;
    font-size: 1rem;
    transition: all 0.3s ease;
    
    &:hover {
        background: darken(#dc3545, 10%);
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
    
    @media screen and (max-width: 768px) {
        padding: 0.75rem 1.5rem;
        font-size: 0.95rem;
    }
}
</style>
