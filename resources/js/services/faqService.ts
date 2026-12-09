import apiService from "./apiService";

export interface FaqTranslations {
    lt: string;
    en: string;
    ru: string;
}

export interface FaqItem {
    id: number;
    name: FaqTranslations;
    description: FaqTranslations;
    is_featured: boolean;
    position: number;
    section?: {
        id: number;
        name: FaqTranslations;
        position: number;
    };
}

export interface FaqSection {
    id: number;
    name: FaqTranslations;
    position: number;
    items?: FaqItem[];
    items_count?: number;
}

export interface FaqResponse {
    success: boolean;
    type: 'all' | 'featured' | 'sections';
    data: FaqSection[] | FaqItem[];
}

class FaqService {
    /**
     * Gauti visus FAQ duomenis
     */
    async getAllFaq(): Promise<FaqResponse> {
        const response = await apiService.get('/faq', {
            params: { type: 'all' }
        });
        return response.data;
    }

    /**
     * Gauti featured FAQ klausimus
     */
    async getFeaturedFaq(): Promise<FaqResponse> {
        const response = await apiService.get('/faq', {
            params: { type: 'featured' }
        });
        return response.data;
    }

    /**
     * Gauti FAQ skyrius
     */
    async getFaqSections(): Promise<FaqResponse> {
        const response = await apiService.get('/faq', {
            params: { type: 'sections' }
        });
        return response.data;
    }
}

export default new FaqService(); 