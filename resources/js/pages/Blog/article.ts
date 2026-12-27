export interface Article {
    reading_minutes?: number
    author?: { name: string; photo?: string | null } | null
    title: string
    subtitle: string | null
    slug: string
    cover: string | null
    category: { title: string; slug: string } | null
    published_at: string
}

export const defaultAuthor = {
    name: 'José Carlos',
    photo: 'https://github.com/carlos0ff.png?size=96',
}

export function articleDate(date: string) {
    return new Intl.DateTimeFormat('pt-BR', { dateStyle: 'long' }).format(new Date(date.replace(' ', 'T')))
}
